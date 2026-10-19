<?php
// Database connection file include karein
include 'db_connect.php'; 

// Response JSON format mein bhejna
header('Content-Type: application/json');

// Nominatim Reverse Geocoding Function (Server-side)
function getAddressFromLatLon($lat, $lon, $email) {
    // ⚠️ Zaroori: Aapka email use ho raha hai User-Agent mein
    $user_agent = "COVID-Care-System/1.0 (Contact: " . $email . ")";
    $url = "https://nominatim.openstreetmap.org/reverse?format=json&lat={$lat}&lon={$lon}&addressdetails=1&zoom=18";

    // Check karein ke cURL enabled hai ya nahi
    if (!function_exists('curl_init')) {
        // Agar cURL enabled nahi hai, toh null return karein
        error_log("cURL is not enabled. Cannot perform reverse geocoding.");
        return null;
    }

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_USERAGENT, $user_agent); // User-Agent set karna
    // Timeout set karna (optional)
    curl_setopt($ch, CURLOPT_TIMEOUT, 10); 
    
    $output = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($http_code == 200 && $output !== false) {
        $data = json_decode($output, true);
        return $data['display_name'] ?? null; // Agar display_name mil jaye toh return karein
    }
    
    // Agar API fail ho jaye ya HTTP code 200 na ho
    error_log("Nominatim API failed with HTTP code: " . $http_code . " or cURL error: " . curl_error($ch));
    return null; 
}


// Check karein ke request POST method aur JSON content type se aayi hai
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // JSON input ko receive aur decode karna
    $json_data = file_get_contents("php://input");
    $data = json_decode($json_data, true);

    // Agar data decode na ho toh error
    if ($data === null) {
        echo json_encode(['success' => false, 'message' => 'Invalid data format received.']);
        exit;
    }
    
    // Form se data extract karna aur escape karna
    $name = $conn->real_escape_string($data['name']);
    $mobile = $conn->real_escape_string($data['mobile']);
    $email = $conn->real_escape_string($data['email']); 
    $password = $data['password']; 
    $user_type = $conn->real_escape_string($data['user_type']);
    
    // Naye Lat/Lon fields
    $lat = $data['latitude'] ?? null; 
    $lon = $data['longitude'] ?? null;

    // Password ko secure tareeke se hash karna
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // 🟢 Step 1: Address ko final karna
    $final_address = $conn->real_escape_string($data['address']); // User ka manually entered ya Lat/Lon placeholder

    if (!empty($lat) && !empty($lon)) {
        // Agar Lat/Lon maujood ho, toh Nominatim se address fetch karein
        $fetched_address = getAddressFromLatLon($lat, $lon, $email);
        
        if ($fetched_address) {
            // Agar address mil jaye, toh usay final address set karein
            $final_address = $conn->real_escape_string($fetched_address);
        }
        // Agar address fetch na ho paye, toh hum woh value hi istemaal karenge jo user ne fill ki hai (i.e. Lat/Lon string)
    }
    // Agar Lat/Lon nahi mili, toh hum user ka manually enter kiya hua address istemaal karenge ($data['address'])
    
    // Check karein ke mobile/email pehle se maujood hai ya nahi
    if ($user_type === 'patient') {
        $check_sql = "SELECT mobile FROM users WHERE mobile = '$mobile' OR email = '$email'";
        $table = 'users';
        $name_col = 'name';
    } elseif ($user_type === 'hospital') {
        $check_sql = "SELECT mobile FROM hospitals WHERE mobile = '$mobile' OR email = '$email'";
        $table = 'hospitals';
        $name_col = 'hospital_name';
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid user type.']);
        $conn->close();
        exit;
    }

    $result = $conn->query($check_sql);

    if ($result->num_rows > 0) {
        echo json_encode(['success' => false, 'message' => 'Yeh mobile number ya email pehle se registered hai. Kripya login karein.']);
        $conn->close();
        exit;
    }

    // Ab data database mein insert karna
    if ($user_type === 'patient') {
        $sql = "INSERT INTO users ($name_col, mobile, email, password, address, user_type) 
                  VALUES ('$name', '$mobile', '$email', '$hashed_password', '$final_address', 'patient')";
    } elseif ($user_type === 'hospital') {
        // Hospital ke liye is_approved default 0 (pending) rahega
        $sql = "INSERT INTO hospitals ($name_col, mobile, email, password, address, is_approved) 
                  VALUES ('$name', '$mobile', '$email', '$hashed_password', '$final_address', 0)";
    }
    
    if (isset($sql) && $conn->query($sql) === TRUE) {
        // Success response
        $success_msg = ($user_type === 'hospital') ? "Your registration is complete. You will be able to log in after Admin approval." : "Your registration has been successful. You can now log in";
        
        echo json_encode([
            'success' => true,
            'message' => $success_msg,
            'redirect' => 'login.php?type=' . $user_type
        ]);

    } else {
        // Database error response
        echo json_encode(['success' => false, 'message' => 'An error occurred during registration: ' . $conn->error]);
    }

    // Connection band karna
    $conn->close();

} else {
    // Agar direct access ho toh wapas registration page par bhej do
    header("Location: index.php");
    exit;
}
?>