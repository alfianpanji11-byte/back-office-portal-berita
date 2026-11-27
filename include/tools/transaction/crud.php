<?php 

class crud_tools{
      // Fungsi untuk mencari id berdasarkan jobdesk
    public function findId($dataArray, $criteria, $key) {
        foreach ($dataArray as $item) {
            if ($item[$key] == $criteria) {
                return $item['id'];
            }
        }
        return null; // Return null jika jobdesk tidak ditemukan
    }

    public function searchArray($array, $pairing, $key, $column){
        // searchArray(arraynya, columnSearch, kunciSearch, value)
        $result = array_search($key, array_column($array, $pairing, $column));
        // array_search(kunci, array_columen(source_data, ))
        return $result;
    }

    public  function limit_text($value, int $max_character ){
        $result = substr($value,0,$max_character) . ' ..';
        return $result;
    }

    

}


?>