<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Controllers\Helpers\HanlderFactory;
use App\Models\DonacionesModel;
use Illuminate\Support\Facades\DB;
use GuzzleHttp\Client;
use App\Notifications\EmailPago;
use Illuminate\Support\Facades\Notification;
use Exception;

class DonacionesController extends Controller
{

    use HanlderFactory;
    
    public function apiCheckoutPage($donativo = null)
    {
        try {
            $monto = strval(intval($donativo->monto_donacion ?? 0));
            $nombre = $donativo->nombre_completo ?? "";
            $correo_electronico = $donativo->correo_electronico ?? "";
            $telefono = $donativo->telefono ?? "";
            $id = $donativo->id_donaciones ?? "";
            $urlPagoComplete = "http://localhost:8000/api/donaciones/update/status/{$id}";

            $products = [
                ["Donativo - Cruz Roja Guatemalteca", "100", "", "1", $monto, "1"]
            ];

            $client = new Client();

            $response = $client->post('https://api-sandboxpayments.qpaypro.com/checkout/register_transaction_store', [
            'headers' => [
                'Accept' => 'application/json',
            ],
            'json' => [
                    "x_login" => "visanetgt_qpay",
                    "x_api_key" => "88888888888",
                    "x_amount" => "24.00",
                    "x_currency_code" => "GTQ",
                    "x_first_name" => $nombre,
                    "x_last_name" => ".",
                    "x_phone" => $telefono,
                    "x_ship_to_address" => "Ship address",
                    "x_ship_to_city" => "Ship City",
                    "x_ship_to_country" => "Guatemala",
                    "x_ship_to_state" => "0",
                    "x_ship_to_zip" => "1010",
                    "x_ship_to_phone" => "11223344",
                    "x_description" => "Order number: 123",
                    "x_url_success" => "",
                    "x_url_error" => "",
                    "x_url_cancel" => "URL_de_procedencia",
                    "http_origin" => "tuempresa.com",
                    "x_company" => "C/F",
                    "x_address" => "Address",
                    "x_city" => "City",
                    "x_country" => "Guatemala",
                    "x_state" => "0",
                    "x_zip" => "1201",
                    "products" => json_encode($products),
                    "x_freight" => "3.00",
                    "taxes" => "1.00",
                    "x_email" => $correo_electronico,
                    "x_type" => "AUTH_ONLY",
                    "x_method" => "CC",
                    "x_invoice_num" => "123",
                    "custom_fields" => json_encode([
                        "idSistema" => "1009",
                        "idCliente" => "2025",
                        "numerodeorden" => "2585"
                    ]),
                    "x_visacuotas" => "si",
                    "x_relay_url" => $urlPagoComplete,
                    "origen" => "PLUGIN",
                    "store_type" => "hostedpage",
                    "x_discount" => "0"
                ],
            ]);
        
            $data = json_decode($response->getBody(), true);
        
            return $data;
            
        } catch (\Exception $e) {

            throw new Exception("{$e}", 1);

        }
    }

    public function envEmailNotificationPago($email = '', $token = '')
    {
        Notification::route('mail', $email)->notify(new EmailPago("https://sandboxpayments.qpaypro.com/checkout/store?token={$token}"));
    }

    public function postSaveDonaciones(Request $request)
    {
        return $this->handleSend(function () use ($request){

            $data = $this->validateFields($request, [
                'nombre_completo',
                'correo_electronico',
                'telefono',
                'direccion',
                'monto_donacion'
            ]);

            $mensaje = $request->input('mensaje') ?? null;

            $newDonacion = $this->createRecord(new DonacionesModel(), [ 
                ...$data,
                'mensaje' => $mensaje,
                'status' => 2 
            ]);

            throw_if(!$newDonacion, Exception::class, "Ooops. ocurrio un error al guardar la donacion.");

            $resultApi = $this->apiCheckoutPage($newDonacion);

            $tokenApi = $resultApi['data']['token'] ?? null;

            $correo = $newDonacion->correo_electronico ?? "";

            $this->envEmailNotificationPago($correo, $tokenApi);

            return $newDonacion;

        }, "Donacion guardada correctamente.", true);
    }

    public function getListFilterDonaciones(Request $request)
    {
        return $this->handleSend(function () use ($request){

            $fecha = $request->input('fecha') ?? null;

            $status = $request->input('status') ?? null;

            $resultDonaciones = DonacionesModel::select('*')
                                              ->when($fecha, function ($q) use ($fecha){
                                                $q->where(DB::raw('DATE(created_at)'), $fecha);
                                              })->get();

            return $resultDonaciones;

        }, "Donaciones listadas correctamente.");
    }

    public function updateStateDonaciones($id)
    {
        return $this->handleSend(function () use ($id){

            $donacion = DonacionesModel::findOrFail($id);

            $donacion->fill([ 'status' => 1 ])->save();

            return $donacion;
            
        }, "Estado editado correctamnte");
    }

}
