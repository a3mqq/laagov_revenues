<?php

use App\Models\EntryFullTransaction;

function roundUpToAny($n, $x = 5)
{
    return (ceil($n) % $x === 0) ? ceil($n) : round(($n + $x / 2) / $x) * $x;
}
function get_area_name()
{
    return str_replace("-", "_", explode('/', request()->url())[3]);
}

function arrayFilter($array)
{

    $array_count = array_count_values($array);

    foreach ($array_count  as $key => $value) {

        if ($value > 2) {
            foreach (array_keys($array, $key, true) as $unsetKey) {
                unset($array[$unsetKey]);
            }
        }
    }
}
function set_custom_date($date = null)
{
    return ($date) ? date('Y-m-d\TH:i', strtotime($date)) : null;
}

function create_database_backup($uid)
{
    $DbName  = env('DB_DATABASE');
    $get_all_table_query = "SHOW TABLES ";
    $result = DB::select(DB::raw($get_all_table_query));

    $prep = "Tables_in_$DbName";
    foreach ($result as $res) {
        $tables[] =  $res->$prep;
    }

    $connect = DB::connection()->getPdo();

    $get_all_table_query = "SHOW TABLES";
    $statement = $connect->prepare($get_all_table_query);
    $statement->execute();
    $result = $statement->fetchAll();


    $output = '';
    foreach ($tables as $table) {
        $show_table_query = "SHOW CREATE TABLE " . $table . "";
        $statement = $connect->prepare($show_table_query);
        $statement->execute();
        $show_table_result = $statement->fetchAll();

        foreach ($show_table_result as $show_table_row) {
            $output .= "\n\n" . $show_table_row["Create Table"] . ";\n\n";
        }
        $select_query = "SELECT * FROM " . $table . "";
        $statement = $connect->prepare($select_query);
        $statement->execute();
        $total_row = $statement->rowCount();

        for ($count = 0; $count < $total_row; $count++) {
            $single_result = $statement->fetch(\PDO::FETCH_ASSOC);
            $table_column_array = array_keys($single_result);
            $table_value_array = array_values($single_result);
            $output .= "\nINSERT INTO $table (";
            $output .= "" . implode(", ", $table_column_array) . ") VALUES (";
            $output .= "'" . implode("','", $table_value_array) . "');\n";
        }
    }
    $path = null;
    try {
        $file_name = 'laa_airport_revenues_database_' . rand() . '.sql';
        $path = Storage::disk('local')->put('public/backups/' . $uid . '/' . $file_name, $output);
    } catch (\Exception $e) {
    }
    Artisan::call('cache:clear');
    Artisan::call('route:clear');
    Artisan::call('config:clear');
    Artisan::call('view:clear');
    return $file_name;
}
function get_year_status()
{
    if(intval(date('d')) <= 15){
        return 'first_half';
    }
    return 'second_half';
}

// function getPaginateIndex($index, $page = 1, $per_page)
// {
//     try {
//         $page = ($page) ?: 1;
//         return $index + (($page * $per_page) - ($per_page - 1));
//     } catch (\Throwable $th) {
//         return 0;
//     }
// }