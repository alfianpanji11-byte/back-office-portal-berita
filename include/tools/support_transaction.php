<?php
    function generateRandomText($length = 10) {
        $characters = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $charactersLength = strlen($characters);
        $randomString = '';
        
        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[random_int(0, $charactersLength - 1)];
        }
        
        return $randomString;
    }


    function buildClausa($data, $key_where){
        $columnsToUpdate = array();
    
        // for input
        if($key_where == false){
            foreach ($data as $key => $value) {
                $columnsToUpdate[] = "$key";
                $clauseToUpdate[]  = ":$key"; 
                $valueToUpdate[$key] = strtolower($value);   
            }
            
            $columns = implode(', ', $columnsToUpdate);
            $clause  = implode(', ', $clauseToUpdate);
            
            // Gabungkan array kolom yang akan diubah menjadi string  
            return array('column' => $columns, 'clause' => $clause, 'value' => $valueToUpdate);

        // for update
        }else{
            // Loop melalui data dan membangun array kolom yang akan diperbarui
            foreach ($data as $key => $value) {
                if($key != $key_where){
                    $clauseToUpdate[]  = $key.'= :'.$key; 
                } 
                $valueToUpdate[$key] = strtolower($value);   
            }
            $clause = implode(', ', $clauseToUpdate);

            return array('clause' => $clause, 'value' => $valueToUpdate);
        }
    
    }

    function alertTransaction($tipe_alert, $message){
        switch($tipe_alert){
            case 'success':
                $alert = '<div class="alert alert-success alert-dismissible">'.
                $alert = '<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>'.
                $alert = '<h5><i class="icon fas fa-check"></i> BERHASIL!</h5>'.
                $alert = str_replace('-',' ',$message).
                $alert = '</div>';
            break;
            
            default:
                $alert = '<div class="alert alert-danger alert-dismissible">'.            
                $alert = '<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>'.
                $alert = '<h5><i class="icon fas fa-ban"></i> GAGAL!</h5>'.
                $alert = str_replace('-',' ', $message).
                $alert = '</div>';
            break;
        }

        return $alert;
    }

    function descriptionLimit($text){
        $text = strip_tags($text);
        if(strlen($text) > 220){
            $result = substr($text,0,220).' ..';
        }elseif(strlen($text) <= 220){
            $result = $text;
        }
        return $result;
    }

    function urlCDN($type_file, $kategori ,$filename){
        $url = 'https://cdn.pulo1000.id/kabupaten';
        
        switch($type_file){
            case 'image':
                $build_cdn  = $url.'/'.$type_file.'/'.$kategori.'/'.$filename;
            break;

            default:
                $build_cdn  = $url.'/'.$type_file.'/'.$filename;
            break;
        }

        $result = $build_cdn;

        return $result;
    }

    function translateCategory($session_list_category, $categoryID){
        foreach ($session_list_category as $item) {
            if ($item['id'] == $categoryID) {
                return $item['kategori'];
            }
        }
        return null; // Return null jika jobdesk tidak ditemukan
    }

    // Fungsi untuk mencari id berdasarkan jobdesk
    function findId($dataArray, $criteria, $key) {
        foreach ($dataArray as $item) {
            if ($item[$key] == $criteria) {
                return $item['id'];
            }
        }
        return null; // Return null jika jobdesk tidak ditemukan
    }

    function searchArray($array, $pairing, $key, $column){
        // searchArray(arraynya, columnSearch, kunciSearch, value)
        $result = array_search($key, array_column($array, $pairing, $column));
        // array_search(kunci, array_columen(source_data, ))
        return $result;
    }

    function translateDate($date){
        $day  = date('l', strtotime($date));
        $date = date('d/m/Y', strtotime($date));
        if($day == 'Sunday'){
            $day = 'Minggu';
    
        }elseif($day == 'Monday'){
            $day = 'Senin';
    
        }elseif($day == 'Tuesday'){
            $day = 'Selasa';
    
        }elseif($day == 'Wednesday'){
            $day = 'Rabu';
    
        }elseif($day == 'Thursday'){
            $day = 'Kamis';
    
        }elseif($day == 'Friday'){
            $day = 'Jumat';
    
        }elseif($day == 'Saturday'){
            $day = 'Sabtu';
            
        }else{
            $day = 'Unknown';
        }
    
        $result = $day.', '.$date;
        return $result;
    }

    function generateSlug($text) {
        // 1. Ubah semua huruf menjadi huruf kecil
        $text = strtolower($text);

        // 2. Hapus karakter selain huruf, angka, spasi, dan strip (-)
        $text = preg_replace('/[^a-z0-9\s-]/', '', $text);

        // 3. Ubah spasi beruntun atau karakter spasi/white-space menjadi satu strip (-)
        $text = preg_replace('/[\s-]+/', '-', $text);

        // 4. Hapus strip (-) yang ada di awal dan di akhir teks
        $text = trim($text, '-');

        return $text;
    }



class FileUploadService{
    /**
     * File yang sudah berhasil dibuat.
     * Digunakan untuk rollback jika proses berikutnya gagal.
     */
    private ?string $uploadedPath = null;


    /**
     * Validasi error dari PHP upload.
     */
    private function validateUploadError(array $file): array
    {
        if (!isset($file['error'])) {
            return [
                'success' => false,
                'code'    => 400,
                'message' => 'Informasi upload file tidak ditemukan.'
            ];
        }

        if ($file['error'] !== UPLOAD_ERR_OK) {
            return [
                'success' => false,
                'code'    => 400,
                'message' => 'Upload file gagal dengan kode: ' . $file['error']
            ];
        }

        return [
            'success' => true,
            'code'    => 200,
            'message' => 'Upload file valid.'
        ];
    }


    /**
     * Filter ukuran file.
     *
     * $maxSize dalam byte.
     */
    public function filterSizeFile(array $file, int $maxSize): array {

        if (!isset($file['size'])) {
            return [
                'success' => false,
                'code'    => 400,
                'message' => 'Ukuran file tidak ditemukan.'
            ];
        }

        if ($file['size'] <= 0) {
            return [
                'success' => false,
                'code'    => 400,
                'message' => 'File kosong.'
            ];
        }

        if ($file['size'] > $maxSize) {
            return [
                'success' => false,
                'code'    => 400,
                'message' => 'Ukuran file melebihi batas yang diperbolehkan.'
            ];
        }

        return [
            'success' => true,
            'code'    => 200,
            'message' => 'Ukuran file valid.'
        ];
    }


    /**
     * Filter ekstensi file.
     */
    public function filterExtFile(array $file, array $allowedExt): array {

        if (empty($file['name'])) {
            return [
                'success' => false,
                'code'    => 400,
                'message' => 'Nama file tidak ditemukan.'
            ];
        }

        $extension = strtolower(
            pathinfo($file['name'], PATHINFO_EXTENSION)
        );

        $allowedExt = array_map(
            'strtolower',
            $allowedExt
        );

        if (!in_array($extension, $allowedExt, true)) {
            return [
                'success' => false,
                'code'    => 400,
                'message' => 'Ekstensi file tidak diperbolehkan.'
            ];
        }

        return [
            'success'   => true,
            'code'      => 200,
            'message'   => 'Ekstensi file valid.',
            'extension' => $extension
        ];
    }


    /**
     * Upload file ke filesystem.
     */
    public function uploadFile(array $file, string $path, string $filename): array {

        if (!isset($file['tmp_name'])) {
            return [
                'success' => false,
                'code'    => 400,
                'message' => 'Temporary file tidak ditemukan.'
            ];
        }

        /*
        * Pastikan directory tersedia.
        */
        if (!is_dir($path)) {

            if (!mkdir($path, 0755, true)) {
                return [
                    'success' => false,
                    'code'    => 500,
                    'message' => 'Directory upload gagal dibuat.'
                ];
            }
        }

        /*
        * Pastikan filename hanya berupa nama file.
        *
        * Ini mencegah filename seperti:
        * ../../file.pdf
        */
        $filename = basename($filename);

        $destination = rtrim($path, DIRECTORY_SEPARATOR)
            . DIRECTORY_SEPARATOR
            . $filename;


        /*
        * Jangan overwrite file secara tidak sengaja.
        */
        if (file_exists($destination)) {
            return [
                'success' => false,
                'code'    => 409,
                'message' => 'File tujuan sudah tersedia.'
            ];
        }


        /*
        * Pindahkan file dari temporary PHP
        * ke filesystem.
        */
        if (!move_uploaded_file(
            $file['tmp_name'],
            $destination
        )) {

            return [
                'success' => false,
                'code'    => 500,
                'message' => 'File gagal dipindahkan.'
            ];
        }


        /*
        * Simpan path untuk rollback.
        */
        $this->uploadedPath = $destination;


        return [
            'success'  => true,
            'code'     => 200,
            'message'  => 'File berhasil diupload.',
            'path'     => $destination,
            'filename' => $filename
        ];
    }


    /**
     * Proses setelah file berhasil diupload.
     *
     * Function ini sengaja dibuat terpisah agar
     * dapat dikembangkan kemudian.
     */
    public function prosesFile( string $path ): array {

        if (!file_exists($path)) {
            return [
                'success' => false,
                'code'    => 500,
                'message' => 'File tidak ditemukan.'
            ];
        }

        /*
        * Logic tambahan dapat diletakkan di sini.
        *
        * Contoh:
        * - permission
        * - rename
        * - generate hash
        * - validasi hasil upload
        * - dll.
        */

        return [
            'success' => true,
            'code'    => 200,
            'message' => 'File berhasil diproses.'
        ];
    }


    /**
     * Rollback file yang sudah berhasil dibuat.
     */
    public function rollback(): void{
        if (
            $this->uploadedPath !== null &&
            file_exists($this->uploadedPath)
        ) {
            unlink($this->uploadedPath);
        }

        $this->uploadedPath = null;
    }


    /**
     * Eksekutor utama.
     */
    public function execute(
        array $file,
        string $path,
        string $filename,
        int $maxSize,
        array $allowedExt,
        ?callable $processor = null
    ): array {

        /*
        * Reset state setiap execute().
        *
        * Penting jika object service digunakan
        * lebih dari satu kali.
        */
        $this->uploadedPath = null;


        try {

            /*
            * STEP 0
            * Validasi status upload PHP.
            */
            $result = $this->validateUploadError($file);

            if (!$result['success']) {
                return $result;
            }


            /*
            * STEP 1
            * Filter ukuran.
            */
            $result = $this->filterSizeFile(
                $file,
                $maxSize
            );

            if (!$result['success']) {
                return $result;
            }


            /*
            * STEP 2
            * Filter ekstensi.
            */
            $result = $this->filterExtFile(
                $file,
                $allowedExt
            );

            if (!$result['success']) {
                return $result;
            }


            /*
            * STEP 3
            * Upload file.
            */
            $result = $this->uploadFile(
                $file,
                $path,
                $filename
            );

            if (!$result['success']) {
                return $result;
            }


            /*
            * STEP 4
            * Proses file.
            */
            $result = $this->prosesFile(
                $result['path']
            );

            if (!$result['success']) {

                $this->rollback();

                return $result;
            }


            /*
            * STEP 5
            * Processor tambahan.
            *
            * Contoh:
            * PdfProcessor::updatePdfTitle()
            */
            if ($processor !== null) {

                $result = $processor(
                    $this->uploadedPath
                );

                if (!$result['success']) {

                    $this->rollback();

                    return $result;
                }
            }


            /*
            * SEMUA BERHASIL.
            */
            return [
                'success'  => true,
                'code'     => 200,
                'message'  => 'File berhasil diproses.',
                'path'     => $this->uploadedPath,
                'filename' => $filename
            ];


        } catch (Throwable $e) {

            /*
            * Exception di tengah workflow.
            */
            $this->rollback();

            return [
                'success' => false,
                'code'    => 500,
                'message' => $e->getMessage()
            ];
        }
    }
}

    
?>