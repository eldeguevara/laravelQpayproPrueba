<?php

namespace App\Http\Controllers\Helpers;

// use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;
use Illuminate\Database\Eloquent\Model;
use Exception;

trait HanlderFactory
{
    public function handleSend(callable $callback, string $messageSuccess = '', $isWithRollBack = false, bool $isFile = false)
    {
        try {

            if($isWithRollBack)
            {
                // Initial Transaction
                DB::beginTransaction();
                // Process Call
                $resultCallback = $callback();
                // Confirm Transaction status
                DB::commit();
            }
            else {
                $resultCallback = $callback();
            }

            if($isFile){

                return $resultCallback;

            }else{

                return response()->json([
                    'message' => "{$messageSuccess}",
                    'status' => true,
                    'data' => $resultCallback
                ], 200);

            }



        }catch (QueryException $e)
        {
            // Rollback Transaccion
            if($isWithRollBack) DB::rollBack();

             // Capture Error
             Log::debug('Error al procesar la solicitud: HandlerService->handleSend() : ' . $e->getMessage() . ' Stack: ' . $e);

            return response()->json([
                'message' => $e->getMessage(),
                'status' => false,
                'data' => null
            ], 500);
        }
        catch (Exception $e)
        {
            // Rollback Transaccion
            if($isWithRollBack) DB::rollBack();

            // Capture Error
            Log::debug('Error al procesar la solicitud: HandlerService->handleSend() : ' . $e->getMessage() . ' Stack: ' . $e);

            return response()->json([
                'message' => $e->getMessage(),
                'status' => false,
                'data' => null
            ], 500);
        }
    }

    public function validateFields(Request $data = null, array $fields = [], array $messages = [])
    {
        $arrayValidate = array();

        foreach ($fields as $key => $value) $arrayValidate["{$value}"] = [ "required" ];

        $validator = Validator::make($data->all(), $arrayValidate);

        throw_if($validator->fails(), Exception::class, implode(", ", $validator->errors()->all()));

        return $validator->validated();
    }

    public function createRecord(Model $model, $fields = [], $exclude = [])
    {

        $fillable = $model->getFillable();
        $data = array_intersect_key($fields, array_flip($fillable));

        // Eliminar los campos especificados en $excluir
        foreach ($exclude as $fieldExclude) {
            unset($data[$fieldExclude]);
        }

        $newRegister = $model::create($data);

        return $newRegister;
    }
}
