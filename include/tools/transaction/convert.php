<?php


class translate{

    public function convert_date($value, $date_result){
        $result = date($date_result, strtotime($value));
        return $result;
    }

    public function translate_month($value){
        $array_month = [
            'January' => 'Januari',
            'Febuary' => 'Febuary',
            'March' => 'Maret',
            'April' => 'April',
            'May' => 'Mei',
            'June' => 'Juni',
            'July' => 'Juli',
            'September' => 'September',
            'October' => 'Oktober',
            'November' => 'November',
            'December' => 'Desember',
        ];

        $month  = date('F', strtotime($value));
        $result = $array_month[$month];

        return $result;
    }



}

?>