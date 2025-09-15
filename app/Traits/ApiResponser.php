<?php

namespace App\Traits;

use Carbon\Carbon;


trait ApiResponser
{

    protected function success($data = null, int $code = 200)
    {
        return response()->json([
            'errors' => false,
            'data' => $data,
            'status_code' => $code
        ], $code);
    }


    protected function error(int $code = 422, $data = null)
    {
        return response()->json([
            'errors' => $data,
            'status_code' => $code
        ], $code);
    }
}
