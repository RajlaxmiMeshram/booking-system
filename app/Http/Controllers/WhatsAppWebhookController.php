<?php
namespace App\Http\Controllers;

use App\Services\WhatsAppBotService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WhatsAppWebhookController extends Controller
{
    public function __construct(private WhatsAppBotService $botService) {}

    public function verify(Request $request)
    {
        $dbVerifyToken = \App\Models\Setting::where('group', 'whatsapp_config')->where('name', 'verify_token')->first();
        $verifyToken = $dbVerifyToken ? data_get($dbVerifyToken->payload, 'value') : config('services.whatsapp.verify_token');
        
        $mode = $request->query('hub_mode');
        $token = $request->query('hub_verify_token');
        $challenge = $request->query('hub_challenge');

        if ($mode && $token) {
            if ($mode === 'subscribe' && $token === $verifyToken) {
                return response($challenge, 200);
            }
        }

        return response('Unauthorized', 403);
    }

    public function handle(Request $request)
    {
        $payload = $request->all();
        Log::info('Incoming WhatsApp message:', $payload);

        $entry = data_get($payload, 'entry.0');
        $change = data_get($entry, 'changes.0');
        $value = data_get($change, 'value');

        if ($value && isset($value['messages'])) {
            $message = data_get($value, 'messages.0');
            $phone = data_get($message, 'from');
            $text = data_get($message, 'text.body');

            if ($phone && $text) {
                $this->botService->handle($phone, $text);
            }
        }

        return response('EVENT_RECEIVED', 200);
    }

    public function simulate(Request $request)
    {
        $request->validate([
            'phone' => 'required|string',
            'message' => 'required|string',
        ]);

        $this->botService->handle($request->phone, $request->message);

        return response()->json(['success' => true]);
    }
}
