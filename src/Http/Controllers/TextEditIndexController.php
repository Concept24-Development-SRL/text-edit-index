<?php

namespace Concept24\TextEditIndex\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TextEditIndexController extends Controller
{

    /**
     * Update model field value
     *
     * @param Request $request
     * @return array
     */
    public function update(Request $request)
    {
        $id = $request->id;
        $field = $request->field;
        $value = $request->value;
        $value_type = $request->value_type;
        $result = collect();
        if($value_type == 'number' && !empty($value)){
            $value  = Str::replace(',', '.', $value);
            $result = Str::of($value)->matchAll('/[^0-9.]/');
        }elseif($value_type =="negative_number" && !empty($value)){
            $value  = Str::replace(',', '.', $value);
            $result = Str::of($value)->matchAll('/[^0-9.-]/');
        }

        if($result->count() > 0){
            return response([
                'success' => false,
                'message' => "Campul {$request->fieldName} trebuie sa contina o valoare numerica."
            ],500);
        }
        //create an instance of a object
        $obj = $request->object::find($id);

        if (!$obj)
            return response([
                'success' => false,
                'message' => "Campul {$request->fieldName} nu a putut fi actualizat deoarece inregistrarea nu mai exista."
            ],500);

        $obj->$field = $value;
        $obj->save();

        return response([
            'success' => true,
            'message' =>"Campul {$request->fieldName} a fost actualizat cu success.",
            'obj'=>$obj,
        ],200);
    }
}
