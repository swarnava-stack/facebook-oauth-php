<?php
// Initialize the session
session_start();
// Update the following variables
$facebook_oauth_app_id = '1437987601808352';
$facebook_oauth_app_secret = '77307bf68febd0e42981df50a7379ee6';
// Must be the direct URL to the facebook-oauth.php file
$facebook_oauth_redirect_uri = 'http://localhost/swarnava/FACEBOOK%20LOGIN/facebook-oauth.php';
$facebook_oauth_version = 'v26.0';
//helper function
function fb_graph_get($path, $token, $version) {
    $ch = curl_init('https://graph.facebook.com/' . $version . '/' . $path);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Authorization: Bearer ' . $token]);
    $out = curl_exec($ch);
    curl_close($ch);
    return $out === false ? ['error' => ['message' => 'cURL request failed']] : json_decode($out, true);
}

// If the user cancelled or Facebook returned an error
if (isset($_GET['error'])) {
    exit('Login cancelled or failed: ' . htmlspecialchars($_GET['error_description'] ?? $_GET['error']));
}

// If the captured code param exists and is valid
if (isset($_GET['code']) && !empty($_GET['code'])) {
    // Verify the state param
    if (!isset($_GET['state'], $_SESSION['fb_state']) || !hash_equals($_SESSION['fb_state'], $_GET['state'])) {
        exit('Invalid state parameter!');
    }
    unset($_SESSION['fb_state']);
    // Execute cURL request to retrieve the access token
    $params = [
        'client_id' => $facebook_oauth_app_id,
        'client_secret' => $facebook_oauth_app_secret,
        'redirect_uri' => $facebook_oauth_redirect_uri,
        'code' => $_GET['code']
    ];
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, 'https://graph.facebook.com/' . $facebook_oauth_version . '/oauth/access_token');
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($params));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $response = curl_exec($ch);
    if ($response === false) {
        $err = curl_error($ch);
        curl_close($ch);
        exit('cURL error: ' . htmlspecialchars($err));
    }
    curl_close($ch);
    $response = json_decode($response, true);
} else {
    // Define params and redirect to Facebook OAuth page
    $_SESSION['fb_state'] = bin2hex(random_bytes(16));
    $params = [
        'client_id' => $facebook_oauth_app_id,
        'redirect_uri' => $facebook_oauth_redirect_uri,
        'auth_type' => 'rerequest',
        'response_type' => 'code',
        'scope' => 'email,user_birthday,user_gender,user_hometown,user_location,user_link,user_age_range,user_friends,user_posts,user_photos,user_likes',
        'state' => $_SESSION['fb_state']

    ];
    header('Location: https://www.facebook.com/' . $facebook_oauth_version . '/dialog/oauth?' . http_build_query($params));
    exit;
}
if (isset($response['access_token']) && !empty($response['access_token'])) {
    $access_token = $response['access_token'];
    // Execute cURL request to retrieve the user info associated with the Facebook account
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, 'https://graph.facebook.com/' . $facebook_oauth_version . '/me?fields=id,name,first_name,last_name,email,picture.type(large),birthday,gender,hometown,location,link,age_range');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Authorization: Bearer ' . $response['access_token']]);
    $response = curl_exec($ch);
    if ($response === false) {
        $err = curl_error($ch);
        curl_close($ch);
        exit('cURL error: ' . htmlspecialchars($err));
    }
    curl_close($ch);
    $profile = json_decode($response, true);
    // Make sure the profile data exists
    if (isset($profile['id'])) {
        // Authenticate the user
        session_regenerate_id(true);
        $_SESSION['facebook_loggedin'] = TRUE;
        $_SESSION['facebook_email'] = $profile['email'] ?? 'Not provided';
        $_SESSION['facebook_name'] = $profile['name'] ?? 'Unknown';
        $_SESSION['facebook_picture'] = $profile['picture']['data']['url'] ?? '';
        $_SESSION['facebook_profile'] = $profile;
        $_SESSION['facebook_permissions'] = fb_graph_get('me/permissions', $access_token, $facebook_oauth_version);
        $_SESSION['facebook_posts']   = fb_graph_get('me/posts?fields=message,story,created_time&limit=5', $access_token, $facebook_oauth_version);
        $_SESSION['facebook_friends'] = fb_graph_get('me/friends?limit=10', $access_token, $facebook_oauth_version);
        $_SESSION['facebook_photos']  = fb_graph_get('me/photos?type=uploaded&fields=picture,created_time&limit=6', $access_token, $facebook_oauth_version);
        $_SESSION['facebook_likes']   = fb_graph_get('me/likes?fields=name&limit=10', $access_token, $facebook_oauth_version);
        $_SESSION['facebook_videos']  = fb_graph_get('me/videos?type=uploaded&fields=description,created_time&limit=5', $access_token, $facebook_oauth_version);
        // Redirect to profile page
        header('Location: profile.php');
        exit;
    } else {
        exit('Could not retrieve profile information! Please try again later!');
    }
} else {
    exit('Invalid access token! ' . htmlspecialchars($response['error']['message'] ?? ''));
}