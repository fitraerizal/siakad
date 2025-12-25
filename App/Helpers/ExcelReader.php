<?php
/**
 * Excel Reader Helper
 * Untuk membaca file Excel (XLS, XLSX) dan CSV
 * Menggunakan PhpSpreadsheet jika tersedia
 */

class ExcelReader
{
    /**
     * Check if PhpSpreadsheet is available
     * @return bool
     */
    private static function isPhpSpreadsheetAvailable()
    {
        return class_exists('PhpOffice\PhpSpreadsheet\IOFactory');
    }
    
    /**
     * Read Excel file
     * @param string $filePath Path ke file Excel
     * @param int $sheetIndex Index sheet (0-based)
     * @param int $startRow Row mulai baca (1-based, default 2 untuk skip header)
     * @return array Array of rows
     */
    public static function read($filePath, $sheetIndex = 0, $startRow = 2)
    {
        $extension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
        
        // Jika PhpSpreadsheet tersedia, gunakan untuk semua format
        if (self::isPhpSpreadsheetAvailable()) {
            return self::readWithPhpSpreadsheet($filePath, $sheetIndex, $startRow);
        }
        
        // Fallback ke method sederhana untuk CSV
        switch ($extension) {
            case 'csv':
                return self::readCSV($filePath, $startRow);
            case 'xls':
            case 'xlsx':
                throw new Exception("Untuk membaca file {$extension}, mohon install PhpSpreadsheet. File autoload.php harus dimuat di init.php");
            default:
                throw new Exception("Format file tidak didukung. Gunakan CSV, XLS, atau XLSX");
        }
    }
    
    /**
     * Read CSV file
     * @param string $filePath Path ke file CSV
     * @param int $startRow Row mulai baca
     * @return array
     */
    private static function readCSV($filePath, $startRow = 2)
    {
        $rows = [];
        $handle = fopen($filePath, 'r');
        
        if ($handle === false) {
            throw new Exception("Tidak dapat membuka file CSV");
        }
        
        // Skip BOM if exists
        $bom = fread($handle, 3);
        if ($bom !== chr(0xEF).chr(0xBB).chr(0xBF)) {
            rewind($handle);
        }
        
        $rowNumber = 1;
        while (($data = fgetcsv($handle, 1000, ',')) !== false) {
            if ($rowNumber >= $startRow) {
                // Trim all values
                $data = array_map('trim', $data);
                // Skip if all empty
                if (!empty(array_filter($data))) {
                    $rows[] = $data;
                }
            }
            $rowNumber++;
        }
        
        fclose($handle);
        return $rows;
    }
    
    
    /**
     * Read Excel menggunakan PhpSpreadsheet
     * @param string $filePath
     * @param int $sheetIndex
     * @param int $startRow
     * @return array
     */
    private static function readWithPhpSpreadsheet($filePath, $sheetIndex = 0, $startRow = 2)
    {
        try {
            // Create reader berdasarkan ekstensi file
            $extension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
            $reader = null;
            
            switch ($extension) {
                case 'xlsx':
                    $reader = \PhpOffice\PhpSpreadsheet\IOFactory::createReader('Xlsx');
                    break;
                case 'xls':
                    $reader = \PhpOffice\PhpSpreadsheet\IOFactory::createReader('Xls');
                    break;
                case 'csv':
                    $reader = \PhpOffice\PhpSpreadsheet\IOFactory::createReader('Csv');
                    // Set delimiter untuk CSV
                    $reader->setDelimiter(',');
                    $reader->setEnclosure('"');
                    $reader->setSheetIndex(0);
                    // Set input encoding untuk CSV
                    $reader->setInputEncoding('UTF-8');
                    break;
                default:
                    throw new Exception("Format file tidak didukung: {$extension}");
            }
            
            // Set read data only untuk performa lebih baik
            $reader->setReadDataOnly(true);
            
            // Load spreadsheet
            $spreadsheet = $reader->load($filePath);
            
            // Get worksheet
            $worksheet = $spreadsheet->getSheet($sheetIndex);
            
            // Get highest row and column
            $highestRow = $worksheet->getHighestRow();
            $highestColumn = $worksheet->getHighestColumn();
            $highestColumnIndex = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::columnIndexFromString($highestColumn);
            
            $rows = [];
            
            // Iterate through rows starting from startRow
            for ($row = $startRow; $row <= $highestRow; $row++) {
                $rowData = [];
                
                // Iterate through columns
                for ($col = 1; $col <= $highestColumnIndex; $col++) {
                    // Convert column index to letter (1 = A, 2 = B, etc)
                    $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($col);
                    $cellCoordinate = $columnLetter . $row;
                    
                    // Get cell value using coordinate string
                    $cell = $worksheet->getCell($cellCoordinate);
                    $cellValue = $cell->getValue();
                    
                    // Handle formatted values (RichText)
                    if ($cellValue instanceof \PhpOffice\PhpSpreadsheet\RichText\RichText) {
                        $cellValue = $cellValue->getPlainText();
                    }
                    
                    // Handle DateTime objects
                    if ($cellValue instanceof \DateTime) {
                        $cellValue = $cellValue->format('Y-m-d');
                    }
                    
                    // Handle dates - cek jika cell adalah tanggal (Excel date serial number)
                    // Excel date biasanya berupa angka (serial number) antara 1 dan beberapa juta
                    // Tanggal valid biasanya antara 1 Jan 1900 (1) sampai beberapa ribu hari kemudian
                    if (is_numeric($cellValue) && $cellValue > 0 && $cellValue < 1000000) {
                        try {
                            // Cek jika ini kemungkinan tanggal Excel (antara 1-1000000)
                            // Tanggal biasa antara 1 (1900-01-01) sampai ~50000 (sekitar tahun 2037)
                            $dateValue = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($cellValue);
                            // Validasi: jika date yang dihasilkan masuk akal (antara 1900-2100)
                            $year = (int)$dateValue->format('Y');
                            if ($year >= 1900 && $year <= 2100) {
                                $cellValue = $dateValue->format('Y-m-d');
                            }
                        } catch (\Exception $e) {
                            // Jika bukan tanggal, lanjutkan dengan value as-is
                        }
                    }
                    
                    // Convert to string dan trim
                    if ($cellValue !== null) {
                        $cellValue = trim((string)$cellValue);
                    } else {
                        $cellValue = '';
                    }
                    
                    $rowData[] = $cellValue;
                }
                
                // Skip jika semua kolom kosong
                if (!empty(array_filter($rowData, function($val) { return $val !== '' && $val !== null; }))) {
                    $rows[] = $rowData;
                }
            }
            
            // Close spreadsheet untuk free memory
            $spreadsheet->disconnectWorksheets();
            unset($spreadsheet);
            unset($reader);
            
            return $rows;
            
        } catch (\Exception $e) {
            throw new Exception("Error membaca file Excel: " . $e->getMessage() . " (File: " . basename($filePath) . ")");
        }
    }
    
    
    /**
     * Validate Excel file
     * @param string $filePath
     * @return bool
     */
    public static function validate($filePath)
    {
        if (!file_exists($filePath)) {
            return false;
        }
        
        $extension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
        $allowedExtensions = ['csv', 'xls', 'xlsx'];
        
        return in_array($extension, $allowedExtensions);
    }
}

