<?php 
// --
class C_Income_Products extends Controller {

    // --
    public function __construct() {
		parent::__construct();
    }
    
    // --
    public function index() {
        // --
        $this->functions->validate_session($this->segment->get('isActive'));
        $this->functions->check_permissions($this->segment->get('modules'), 'Income_Products');
        // --
        $this->view->set_js('index');       // -- Load JS
        $this->view->set_menu(array('modules' => $this->segment->get('modules'), 'view' => 'Income_Products')); // -- Active Menu
        $this->view->set_view('index');     // -- Load View
    }
    //---------------------------LISTADO DE INCOME_PRODUCTS Y INCOME_PRODUCTS_DETAILS----------------------------
    
    public function get_income_products() {

            $this->functions->validate_session($this->segment->get('isActive'));
        
            if ($_SERVER['REQUEST_METHOD'] === 'GET') {
                $obj = $this->load_model('Income_Products');

                 // Actualizamos productos vencidos antes de obtener los datos
                $obj->update_expired_products();
                $response = $obj->get_income_products(); // Obtenemos datos del modelo
        
            
                switch($response['status']){
                    case 'OK':
                        $prod_pendientes = array_filter($response['result'],function($item){
                            return $item['status'] === 1;
                        });

                        $warning_message =null;
                        if (!empty($prod_pendientes)) {
                            $count_pedding = count($prod_pendientes);
                            $warning_message = array(
                                'show' => true,
                                'count' => $count_pedding,
                                'message' =>"¡Atencion! Tiene {$count_pedding} registro(s) pendientes(s) por verificar. ",
                                'action' => 'showPending'            
                            );
                        }

                        $json = [
                            'status' => 'OK',
                            'type' => 'success',
                            'msg' => 'Listado de registros encontrados.',
                            'data' => $response['result'],
                            'warning' => $warning_message
                        ];
                        break;
                    case 'ERROR':
                        $json = [
                            'status' => 'ERROR',
                            'type' => 'warning',
                            'msg' => 'No se encontraron registros en el sistema.',
                            'data' => []
                        ];
                        break;
                }
            } else {
                $json = [
                    'status' => 'ERROR',
                    'type' => 'error',
                    'msg' => 'Método no permitido.',
                    'data' => []
                ];
            }
        
            header('Content-Type: application/json');
            echo json_encode($json);
            exit;
    }
    
    //--------------------------- BUSQUEDA POR ID DE INCOME_PRODUCTS Y INCOME_PRODUCTS_DETAILS----------------------------
    public function get_income_products_by_id() {
        $this->functions->validate_session($this->segment->get('isActive'));

        $request = $_SERVER['REQUEST_METHOD'];

        if ($request === 'GET') {
            // Obtener el ID desde la URL correctamente
            $input = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

            if ($input !== false && $input !== null) {
                $obj = $this->load_model('Income_Products');
                $bind = ['id' => $input]; // ✅ Pasa el ID como array asociativo

                $response = $obj->get_income_products_by_id($bind);

                switch ($response['status']) {
                    case 'OK':
                        $json = [
                            'status' => 'OK',
                            'type' => 'success',
                            'msg' => 'Ingreso de productos encontrado.',
                            'data' => $response['result']
                        ];
                        break;

                    case 'ERROR':
                        $json = [
                            'status' => 'ERROR',
                            'type' => 'warning',
                            'msg' => 'No se encontró el ingreso de productos.',
                            'data' => []
                        ];
                        break;

                    case 'EXCEPTION':
                        $json = [
                            'status' => 'ERROR',
                            'type' => 'error',
                            'msg' => $response['result'],
                            'data' => []
                        ];
                        break;
                }
            } else {
                $json = [
                    'status' => 'ERROR',
                    'type' => 'warning',
                    'msg' => 'No se enviaron los campos necesarios o el ID no es válido.',
                    'data' => []
                ];
            }
        } else {
            $json = [
                'status' => 'ERROR',
                'type' => 'error',
                'msg' => 'Método no permitido.',
                'data' => []
            ];
        }

        header('Content-Type: application/json');
        echo json_encode($json);
    }
    
    //-----------------------------  DETAILS ------------------------------
    public function income_products_details() {
        $this->functions->validate_session($this->segment->get('isActive'));

        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            if (!isset($_GET['id_income_products']) || empty($_GET['id_income_products'])) {
                $json = [
                    'status' => 'ERROR',
                    'type' => 'error',
                    'msg' => 'ID del ingreso de productos no proporcionado.'
                ];
            } else {
                $id_income_product = intval($_GET['id_income_products']);

                // Verificar que el ID sea válido
                if ($id_income_product <= 0) {
                    $json = [
                        'status' => 'ERROR',
                        'type' => 'error',
                        'msg' => 'ID del ingreso de productos no válido.'
                    ];
                } else {
                    $obj = $this->load_model('Income_Products');
                    $response = $obj->get_income_product_details($id_income_product);

                    if (isset($response['status']) && $response['status'] === 'OK') {
                        $json = [
                            'status' => 'OK',
                            'type' => 'success',
                            'msg' => 'Detalles del ingreso de productos encontrados.',
                            'result' => $response['result']
                        ];
                    } else {
                        $json = [
                            'status' => 'ERROR',
                            'type' => 'warning',
                            'msg' => 'No se encontraron detalles para este ingreso de productos.',
                            'result' => []
                        ];
                    }
                }
            }
        } else {
            $json = [
                'status' => 'ERROR',
                'type' => 'error',
                'msg' => 'Método no permitido.'
            ];
        }

        header('Content-Type: application/json');
        echo json_encode($json);
        exit;
    }

    //--------------------- CREATE INCOME PRODUCTS -------------------------
    public function create_income_products() {
        header('Content-Type: application/json');

        $this->functions->validate_session($this->segment->get('isActive'));

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $input = json_decode(file_get_contents('php://input'), true);
            if (empty($input)) {
                $input = filter_input_array(INPUT_POST);
            }

            file_put_contents("log.txt", print_r($input, true), FILE_APPEND); // Depuración

            if (!empty($input['id_client']) && !empty($input['id_voucher_type']) && !empty($input['id_payment_type'])
                && !empty($input['id_payment_shape']) && !empty($input['series']) && !empty($input['number_serial'])
                && !empty($input['expiration_date'])) {

                // Limpiar y validar los datos
                $id_client = $this->functions->clean_string($input['id_client']);
                $id_voucher_type = $this->functions->clean_string($input['id_voucher_type']);
                $id_payment_type = $this->functions->clean_string($input['id_payment_type']);
                $id_payment_shape = $this->functions->clean_string($input['id_payment_shape']);
                $series = $this->functions->clean_string($input['series']);
                $number_serial = $this->functions->clean_string($input['number_serial']);
                $expiration_date = $this->functions->clean_string($input['expiration_date']);

                // Validar formato de fecha
                if (!strtotime($expiration_date)) {
                    echo json_encode(['status' => 'ERROR', 'msg' => 'Fecha de expiración no válida.']);
                    return;
                }

                // Preparar los datos para la inserción
                $bind = array(
                    'id_client' => $id_client,
                    'id_voucher_type' => $id_voucher_type,
                    'series' => $series,
                    'number_serial' => $number_serial,
                    'expiration_date' => $expiration_date,
                    'id_payment_type' => $id_payment_type,
                    'id_payment_shape' => $id_payment_shape,
                    'status' => 1
                );

                // Insertar y obtener el ID generado
                $obj = $this->load_model('Income_Products');
                $insertedId = $obj->create_income_products($bind);

                if ($insertedId) {
                    echo json_encode(['status' => 'OK', 'id' => $insertedId]);
                } else {
                    echo json_encode(['status' => 'ERROR', 'msg' => 'No se pudo crear el ingreso.']);
                }
            } else {
                echo json_encode(['status' => 'ERROR', 'msg' => 'Campos obligatorios faltantes.']);
            }
        }
    }

    //--------------------- INSERT INCOME PRODUCTS DETAILS -------------------------
    public function create_income_products_details() {
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $input = json_decode(file_get_contents('php://input'), true);

            // Asegurarse de que se han enviado productos
            if (empty($input['productos'])) {
                echo json_encode(['status' => 'ERROR', 'msg' => 'No se enviaron productos.']);
                return;
            }

            $obj = $this->load_model('Income_Products');
            $insertCount = 0;

            foreach ($input['productos'] as $producto) {
                $result = $obj->insertIncomeProductDetails($producto);
                if ($result === true) {
                    $insertCount++;
                }
            }

            if ($insertCount > 0) {
                echo json_encode(['status' => 'OK', 'message' => 'Productos insertados correctamente.', 'insertados' => $insertCount]);
            } else {
                echo json_encode(['status' => 'ERROR', 'msg' => 'No se pudieron insertar los productos.']);
            }
        }
    }

    //----------------- Eliminar un ingreso y sus detalles ----------------- 
    public function delete_income_products() {


            $this->functions->validate_session($this->segment->get('isActive')); // Validar sesión
            $request = $_SERVER['REQUEST_METHOD'];
        
            if ($request === 'POST') {
                $input = json_decode(file_get_contents('php://input'), true);
                if (empty($input)) {
                    $input = filter_input_array(INPUT_POST);
                }
        
                if (!empty($input['id_income_product'])) {
                    $bind = array(
                        'id_income_product' => intval($input['id_income_product'])
                    );
        
                    $obj = $this->load_model('Income_Products'); // Cargar modelo
                    $response = $obj->delete_income_products($bind); // Ejecutar eliminación
        
                    switch ($response['status']) {
                        case 'OK':
                            $json = array(
                                'status' => 'OK',
                                'type' => 'success',
                                'msg' => 'Registro eliminado exitosamente.',
                                'data' => array()
                            );
                            break;
                        case 'ERROR':
                            $json = array(
                                'status' => 'ERROR',
                                'type' => 'warning',
                                'msg' => 'No se pudo eliminar el registro, verificar.',
                                'data' => array(),
                            );
                            break;
                        case 'EXCEPTION':
                            $json = array(
                                'status' => 'ERROR',
                                'type' => 'error',
                                'msg' => $response['result']->getMessage(),
                                'data' => array()
                            );
                            break;
                    }
                } else {
                    $json = array(
                        'status' => 'ERROR',
                        'type' => 'warning',
                        'msg' => 'No se enviaron los campos necesarios, verificar.',
                        'data' => array()
                    );
                }
            } else {
                $json = array(
                    'status' => 'ERROR',
                    'type' => 'error',
                    'msg' => 'Método no permitido.',
                    'data' => array()
                );
            }
        
            header('Content-Type: application/json');
            echo json_encode($json);
    }
    //--------------------------- UPDATE -----------------------------------

    public function update_income_product() {
        $this->functions->validate_session($this->segment->get('isActive'));
    
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $input = json_decode(file_get_contents('php://input'), true);
            if (empty($input)) {
                $input = filter_input_array(INPUT_POST);
            }
    
           
            if (isset($input['products']) && count($input['products']) > 0) {
                $products = $input['products'];  
                unset($input['products']);      
    
             
                $obj = $this->load_model('Income_Products');
                $response = $obj->update_income_product($input);
    
                if ($response['status'] === 'OK') {
                    foreach ($products as $producto) {
                        $productoData = [
                            'id_income_products' => $input['id_income_product'], 
                            'id_product' => $producto['id_product'], 
                            'quantity' => $producto['quantity'], 
                            'subtotal' => $producto['subtotal'], 
                            'full_purchase' => $producto['full_purchase']
                        ];
                        $obj->insertIncomeProductDetails($productoData);
                    }
                }

                $json = [
                    'status' => $response['status'],
                    'type' => $response['status'] === 'OK' ? 'success' : 'error',
                    'msg' => $response['message'] ?? 'Ocurrió un error al actualizar la compra.'
                ];
            } else {
               
                $obj = $this->load_model('Income_Products');
                $response = $obj->update_income_product($input);
                
                $json = [
                    'status' => $response['status'],
                    'type' => $response['status'] === 'OK' ? 'success' : 'error',
                    'msg' => $response['message'] ?? 'Ocurrió un error al actualizar la compra.'
                ];
            }
        } else {
            $json = [
                'status' => 'ERROR',
                'type' => 'error',
                'msg' => 'Método no permitido.'
            ];
        }
    
        header('Content-Type: application/json');
        echo json_encode($json);
    }

    //------------------- NUEVA FUNCIÓN SINCRONIZADA -------------------
    public function save_income_from_reception() {
    header('Content-Type: application/json');
    $this->functions->validate_session($this->segment->get('isActive'));

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // 1. Recibimos los datos del JS
        $id_guest = $this->functions->clean_string($_POST['id_guest'] ?? '');
        // OJO: Asegúrate que el JS envíe 'total_price'
        $precio_total = $_POST['total_price'] ?? 0; 

        $obj = $this->load_model('Income_Products');

        // 2. Preparamos la cabecera (La Venta)
        $bind = array(
            'id_client'        => (int)$id_guest, // El ID 7 (Gabriel)
            'series'           => 'REC',
            'number_serial'    => (string)time(), 
            'expiration_date'  => date('Y-m-d'),
            'id_voucher_type'  => 1, 
            'id_payment_type'  => 1,
            'id_payment_shape' => 1,
            'status'           => 1 
        );

        $insertedId = $obj->create_income_products($bind);

        if ($insertedId) {
            // 3. ¡AQUÍ ESTÁ EL TRUCO! Insertamos el detalle para que el costo no sea NULL
            $detalle = [
                'id_income_products' => $insertedId,
                'id_product' => 1, // Un ID de producto que exista en tu tabla 'product'
                'quantity' => 1,
                'subtotal' => $precio_total,
                'full_purchase' => $precio_total
            ];
            
            $obj->insertIncomeProductDetails($detalle);

            echo json_encode(['status' => 'OK', 'msg' => 'Sincronizado con éxito', 'id' => $insertedId]);
        } else {
            echo json_encode(['status' => 'ERROR', 'msg' => 'Error al guardar en la base de datos']);
        }
    }
    exit;
}
}   
