<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Product;
use PayPal\Api\Payer;
use PayPal\Api\Amount;
use PayPal\Api\Payment;
use PayPal\Api\Transaction;
use PayPal\Rest\ApiContext;
use Illuminate\Http\Request;
use PayPal\Api\RedirectUrls;
use PayPal\Api\PaymentExecution;
use Illuminate\Support\Facades\Auth;
use \PayPal\Auth\OAuthTokenCredential;
use Illuminate\Support\Facades\Config;
use PayPal\Exception\PayPalConnectionException;
use Srmklive\PayPal\Services\PayPal as PayPalClient;


class PaymentController extends Controller
{
    private $apiContext;

    public function __construct()
    {
        //primer paso es autenticar nuestras credenciales
        $keysPaypal = Config('paypal');

        $this->apiContext = new ApiContext(
            new OAuthTokenCredential(
                $keysPaypal['client_id'],
                $keysPaypal['client_secret']
            )
        );
    }

    public function payWithPaypal(Request $request)
    {
        $cartItems = session()->get('4yTlTDKu3oJOfzD_cart_items')->toArray();

        // Verificar el stock antes de proceder con el pago
        try {
            $this->verifyStock($cartItems);
        } catch (Exception $ex) {
            session()->flash('error', $ex->getMessage());
            return redirect()->route('cart.list');
        }

        $cantidad = $request->input('amount');

        // usuario que va a pagar
        $payer = new Payer();
        $payer->setPaymentMethod('paypal'); //metodo de pago

        //cantidad y tipo de moneda
        $amount = new Amount();
        $amount->setTotal($cantidad);
        $amount->setCurrency('MXN');

        //crear una transaccion
        $transaction = new Transaction();
        $transaction->setAmount($amount);

        //redireccion 
        $callbackUrl = url('paypal/status');

        $redirectUrls = new RedirectUrls();
        $redirectUrls->setReturnUrl($callbackUrl)
            ->setCancelUrl($callbackUrl);

        $payment = new Payment();
        $payment->setIntent('sale')
            ->setPayer($payer)
            ->setTransactions(array($transaction))
            ->setRedirectUrls($redirectUrls);

        try {
            $payment->create($this->apiContext);

            return redirect()->away($payment->getApprovalLink());
        } catch (PayPalConnectionException $ex) {
            session()->flash('error', 'Error, hubo un problema para conectarse con PayPal');
            return redirect()->route('cart.list');
        } catch (Exception $ex) {
            session()->flash('error', 'Error, hubo un problema para procesar el pago');
            return redirect()->route('cart.list');
        }
    }

    public function paypalStatus(Request $request)
    {

        $paymentId = $request->input('paymentId');
        $payerId = $request->input('PayerID');
        $token = $request->input('token');

        if (!$payerId || !$paymentId || !$token) {
            session()->flash('error', 'No se pudo proceder el pago con Paypal');
            return redirect()->route('cart.list');
        }

        try {
            $payment = Payment::get($paymentId, $this->apiContext);

            $execution = new PaymentExecution();
            $execution->setPayerId($payerId);

            $result = $payment->execute($execution, $this->apiContext);

            // Variables con información de usuario y productos
            $comprador = $result->getPayer()->getPayerInfo()->toArray();
            $monto = $result->getTransactions()[0]->getAmount()->toArray();
            $cartItems = session()->get('4yTlTDKu3oJOfzD_cart_items')->toArray();


            if ($result->getState() === 'approved') {
                $status = 'Listo, pago realizado con éxito';

                //crear nueva orden con datos de usuario y paypal
                if (Auth::check()) {
                    $orden = Order::create([
                        'id_customer' => Auth::id(),
                        'status' => 'Activo',
                        'required_date' => now()->toDateString(),
                        'ship_address' => $comprador['shipping_address']['line1'],
                        'ship_postal_code' => $comprador['shipping_address']['postal_code'],
                        'ship_state' => $comprador['shipping_address']['state']
                    ]);

                    // Insertar solo los detalles del primer producto
                    $primerProducto = reset($cartItems);
                    //dd($primerProducto);

                    //crear nueva orden detalle
                    $ordenDetalle = OrderDetail::create([
                        'id_order' => $orden->id,
                        'id_product' => $primerProducto['id'],
                        'unit_price' => $primerProducto['price'],
                        'quantity' => $primerProducto['quantity'],
                        'status' => 'Activo'
                    ]);
                }

                $this->reduceStockForProducts($cartItems);

                //redireccionar resultados
                return redirect('/store/payments-result')->with([
                    'status' => $status,
                    'comprador' => $comprador,
                    'monto' => $monto,
                    'cartItems' => $cartItems,
                    'num_order' => $orden->id
                ]);
            }

            $status = 'Pago declinado, no se logró procesar el pago con PayPal';
            return redirect('/store/payments-result')->with(['status' => $status]);
        } catch (PayPalConnectionException $ex) {
            session()->flash('error', 'Hubo un problema con la conexión con Paypal.');
            return redirect()->route('cart.list');
        } catch (Exception $ex) {
            session()->flash('error', 'Hubo un problema con el proceso de pago intentar más tarde.');
            return redirect()->route('cart.list');
        }
    }

    public function verifyStock($cartItems)
    {
        foreach ($cartItems as $item) {
            $product = Product::find($item['id']);

            if (!$product || $product->stock < $item['quantity']) {
                throw new Exception('No hay suficiente stock disponible para realizar su compra');
            }
        }
    }

    public function reduceStockForProducts($cartItems)
    {
        foreach ($cartItems as $item) {
            $product = Product::find($item['id']);

            if ($product && $product->stock >= $item['quantity']) {
                $product->stock -= $item['quantity'];
                $product->save();
            }
        }
    }
}
