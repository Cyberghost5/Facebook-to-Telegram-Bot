<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$pageId = env('FACEBOOK_PAGE_ID');
$pageAccessToken = env('FACEBOOK_PAGE_ACCESS_TOKEN');

if (!$pageId || !$pageAccessToken) {
    echo "❌ Please configure FACEBOOK_PAGE_ID and FACEBOOK_PAGE_ACCESS_TOKEN in your .env file first.\n";
    exit(1);
}

echo "🔍 Looking for Instagram Business Account connected to Facebook Page...\n\n";

try {
    $client = new \GuzzleHttp\Client([
        'base_uri' => 'https://graph.facebook.com/v18.0/',
        'verify' => false,
    ]);

    // Get Instagram Business Account ID from Facebook Page
    $response = $client->get("{$pageId}", [
        'query' => [
            'fields' => 'instagram_business_account',
            'access_token' => $pageAccessToken,
        ]
    ]);

    $data = json_decode($response->getBody()->getContents(), true);

    if (isset($data['instagram_business_account']['id'])) {
        $igAccountId = $data['instagram_business_account']['id'];
        
        echo "✅ Instagram Business Account Found!\n\n";
        echo "Instagram Account ID: {$igAccountId}\n\n";
        echo "Add this to your .env file:\n";
        echo "INSTAGRAM_ACCOUNT_ID={$igAccountId}\n\n";
        
        // Get Instagram account details
        $igResponse = $client->get("{$igAccountId}", [
            'query' => [
                'fields' => 'username,name,profile_picture_url',
                'access_token' => $pageAccessToken,
            ]
        ]);
        
        $igData = json_decode($igResponse->getBody()->getContents(), true);
        
        if (isset($igData['username'])) {
            echo "📸 Instagram Account: @{$igData['username']}\n";
            echo "   Name: {$igData['name']}\n";
        }
        
    } else {
        echo "❌ No Instagram Business Account found connected to this Facebook Page.\n\n";
        echo "To connect Instagram:\n";
        echo "1. Go to Meta Business Suite (business.facebook.com)\n";
        echo "2. Go to Settings > Instagram accounts\n";
        echo "3. Connect your Instagram Business/Creator account\n";
        echo "4. Make sure it's linked to your Facebook Page\n";
    }

} catch (\Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}
