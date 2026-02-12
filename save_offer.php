<?php
// ----------------------
// Dynamic CORS headers
// ----------------------
$origin = $_SERVER['HTTP_ORIGIN'] ?? '';

$allowed_origins = [
    'http://localhost:5174',
    'http://127.0.0.1:5174',
    'http://10.190.102.25',
    'http://example.com'
];

if (in_array($origin, $allowed_origins)) {
    header("Access-Control-Allow-Origin: $origin");
    header("Access-Control-Allow-Credentials: true");
    header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
    header("Access-Control-Allow-Headers: Content-Type, Authorization");
}

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

header('Content-Type: application/json');

include_once "config.php";

/* ================================
   START SESSION
================================ */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* ================================
   VALIDATE SESSION USER (ADMIN)
================================ */
$sessionUser = $_SESSION['user'] ?? null;

if (!$sessionUser || $sessionUser['role'] !== 'admin') {
    echo json_encode([
        "success" => false,
        "message" => "Unauthorized"
    ]);
    exit;
}

/* ================================
   READ REQUEST BODY
================================ */
$data = json_decode(file_get_contents("php://input"), true);

/* ================================
   HELPER FUNCTION
================================ */
function intOrNull($value) {
    return ($value !== "" && $value !== null) ? (int)$value : null;
}

/* ================================
   INSERT OFFER (MAPTOLL.OFFERS)
================================ */
try {
    $stmt = $pdo->prepare("
        INSERT INTO offers (
            skip_customer_info,
            customer_id,
            offer_number,
            customer_name,
            vat_number,
            contact_person,
            address,
            postal_code,
            city,
            country,
            offer_valid_days,
            start_date,
            contract_length_months,
            contract_type,
            billing_period,
            cts_quantity,
            cts_price,
            cts_discount,
            gateways_quantity,
            gateways_price,
            gateways_discount,
            han_port_quantity,
            han_port_price,
            han_port_discount,
            temp_humid_quantity,
            temp_humid_price,
            temp_humid_discount,
            air_quality_quantity,
            air_quality_price,
            air_quality_discount,
            baspaket_enabled,
            baspaket_one_time,
            baspaket_monthly,
            baspaket_discount,
            configuration_enabled,
            configuration_one_time,
            configuration_monthly,
            configuration_discount,
            shipping_enabled,
            shipping_one_time,
            shipping_monthly,
            shipping_discount,
            energy_insights_enabled,
            energy_insights_one_time,
            energy_insights_monthly,
            energy_insights_discount,
            production_package_enabled,
            production_package_one_time,
            production_package_monthly,
            production_package_discount,
            api_enabled,
            api_one_time,
            api_monthly,
            api_discount,
            high_res_data_enabled,
            high_res_data_one_time,
            high_res_data_monthly,
            high_res_data_discount,
            custom_solution_enabled,
            custom_solution_one_time,
            custom_solution_monthly,
            custom_solution_discount,
            user_accounts_quantity,
            user_accounts_monthly,
            user_accounts_discount,
            custom_dashboard_quantity,
            custom_dashboard_monthly,
            custom_dashboard_discount,
            status,
            storlek

        ) VALUES (
            :skip_customer_info,
            :customer_id,
            :offer_number,
            :customer_name,
            :vat_number,
            :contact_person,
            :address,
            :postal_code,
            :city,
            :country,
            :offer_valid_days,
            :start_date,
            :contract_length_months,
            :contract_type,
            :billing_period,
            :cts_quantity,
            :cts_price,
            :cts_discount,
            :gateways_quantity,
            :gateways_price,
            :gateways_discount,
            :han_port_quantity,
            :han_port_price,
            :han_port_discount,
            :temp_humid_quantity,
            :temp_humid_price,
            :temp_humid_discount,
            :air_quality_quantity,
            :air_quality_price,
            :air_quality_discount,
            :baspaket_enabled,
            :baspaket_one_time,
            :baspaket_monthly,
            :baspaket_discount,
            :configuration_enabled,
            :configuration_one_time,
            :configuration_monthly,
            :configuration_discount,
            :shipping_enabled,
            :shipping_one_time,
            :shipping_monthly,
            :shipping_discount,
            :energy_insights_enabled,
            :energy_insights_one_time,
            :energy_insights_monthly,
            :energy_insights_discount,
            :production_package_enabled,
            :production_package_one_time,
            :production_package_monthly,
            :production_package_discount,
            :api_enabled,
            :api_one_time,
            :api_monthly,
            :api_discount,
            :high_res_data_enabled,
            :high_res_data_one_time,
            :high_res_data_monthly,
            :high_res_data_discount,
            :custom_solution_enabled,
            :custom_solution_one_time,
            :custom_solution_monthly,
            :custom_solution_discount,
            :user_accounts_quantity,
            :user_accounts_monthly,
            :user_accounts_discount,
            :custom_dashboard_quantity,
            :custom_dashboard_monthly,
            :custom_dashboard_discount,
            :status,
            :storlek

        )
    ");

    $stmt->execute([
        ':skip_customer_info'            => intOrNull($data['skip_customer_info'] ?? 0),
        ':customer_id'                   => $data['customer_id'] ?? null,
        ':offer_number'                  => $data['offer_number'] ?? null,
        ':customer_name'                 => $data['customer_name'] ?? null,
        ':vat_number'                    => $data['vat_number'] ?? null,
        ':contact_person'                => $data['contact_person'] ?? null,
        ':address'                       => $data['address'] ?? null,
        ':postal_code'                   => $data['postal_code'] ?? null,
        ':city'                          => $data['city'] ?? null,
        ':country'                       => $data['country'] ?? null,
        ':offer_valid_days'              => intOrNull($data['offer_valid_days'] ?? null),
        ':start_date'                    => $data['start_date'] ?? null,
        ':contract_length_months'        => intOrNull($data['contract_length_months'] ?? null),
        ':contract_type'                 => $data['contract_type'] ?? null,
        ':billing_period'                => $data['billing_period'] ?? null,
        ':cts_quantity'                  => intOrNull($data['cts_quantity'] ?? null),
        ':cts_price'                     => $data['cts_price'] ?? null,
        ':cts_discount'                  => $data['cts_discount'] ?? null,
        ':gateways_quantity'             => intOrNull($data['gateways_quantity'] ?? null),
        ':gateways_price'                => $data['gateways_price'] ?? null,
        ':gateways_discount'             => $data['gateways_discount'] ?? null,
        ':han_port_quantity'             => intOrNull($data['han_port_quantity'] ?? null),
        ':han_port_price'                => $data['han_port_price'] ?? null,
        ':han_port_discount'             => $data['han_port_discount'] ?? null,
        ':temp_humid_quantity'           => intOrNull($data['temp_humid_quantity'] ?? null),
        ':temp_humid_price'              => $data['temp_humid_price'] ?? null,
        ':temp_humid_discount'           => $data['temp_humid_discount'] ?? null,
        ':air_quality_quantity'          => intOrNull($data['air_quality_quantity'] ?? null),
        ':air_quality_price'             => $data['air_quality_price'] ?? null,
        ':air_quality_discount'          => $data['air_quality_discount'] ?? null,
        ':baspaket_enabled'              => intOrNull($data['baspaket_enabled'] ?? 0),
        ':baspaket_one_time'             => $data['baspaket_one_time'] ?? null,
        ':baspaket_monthly'              => $data['baspaket_monthly'] ?? null,
        ':baspaket_discount'             => $data['baspaket_discount'] ?? null,
        ':configuration_enabled'         => intOrNull($data['configuration_enabled'] ?? 0),
        ':configuration_one_time'        => $data['configuration_one_time'] ?? null,
        ':configuration_monthly'         => $data['configuration_monthly'] ?? null,
        ':configuration_discount'        => $data['configuration_discount'] ?? null,
        ':shipping_enabled'              => intOrNull($data['shipping_enabled'] ?? 0),
        ':shipping_one_time'             => $data['shipping_one_time'] ?? null,
        ':shipping_monthly'              => $data['shipping_monthly'] ?? null,
        ':shipping_discount'             => $data['shipping_discount'] ?? null,
        ':energy_insights_enabled'       => intOrNull($data['energy_insights_enabled'] ?? 0),
        ':energy_insights_one_time'      => $data['energy_insights_one_time'] ?? null,
        ':energy_insights_monthly'       => $data['energy_insights_monthly'] ?? null,
        ':energy_insights_discount'      => $data['energy_insights_discount'] ?? null,
        ':production_package_enabled'    => intOrNull($data['production_package_enabled'] ?? 0),
        ':production_package_one_time'   => $data['production_package_one_time'] ?? null,
        ':production_package_monthly'    => $data['production_package_monthly'] ?? null,
        ':production_package_discount'   => $data['production_package_discount'] ?? null,
        ':api_enabled'                   => intOrNull($data['api_enabled'] ?? 0),
        ':api_one_time'                  => $data['api_one_time'] ?? null,
        ':api_monthly'                   => $data['api_monthly'] ?? null,
        ':api_discount'                  => $data['api_discount'] ?? null,
        ':high_res_data_enabled'         => intOrNull($data['high_res_data_enabled'] ?? 0),
        ':high_res_data_one_time'        => $data['high_res_data_one_time'] ?? null,
        ':high_res_data_monthly'         => $data['high_res_data_monthly'] ?? null,
        ':high_res_data_discount'        => $data['high_res_data_discount'] ?? null,
        ':custom_solution_enabled'       => intOrNull($data['custom_solution_enabled'] ?? 0),
        ':custom_solution_one_time'      => $data['custom_solution_one_time'] ?? null,
        ':custom_solution_monthly'       => $data['custom_solution_monthly'] ?? null,
        ':custom_solution_discount'      => $data['custom_solution_discount'] ?? null,
        ':user_accounts_quantity'        => intOrNull($data['user_accounts_quantity'] ?? null),
        ':user_accounts_monthly'         => $data['user_accounts_monthly'] ?? null,
        ':user_accounts_discount'        => $data['user_accounts_discount'] ?? null,
        ':custom_dashboard_quantity'     => intOrNull($data['custom_dashboard_quantity'] ?? null),
        ':custom_dashboard_monthly'      => $data['custom_dashboard_monthly'] ?? null,
        ':custom_dashboard_discount'     => $data['custom_dashboard_discount'] ?? null,
        ':status'                        => $data['status'] ?? null,
        ':storlek'                       => intOrNull($data['storlek'] ?? 0)

    ]);

    echo json_encode([
        "success" => true,
        "message" => "Offer saved",
        "data" => $data
    ]);

} catch (PDOException $e) {
    echo json_encode([
        "success" => false,
        "message" => "Database error",
        "details" => $e->getMessage(),
    ]);
}
