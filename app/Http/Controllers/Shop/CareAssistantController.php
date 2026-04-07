<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CareAssistantController extends Controller
{
    private string $sessionKey = 'flowerway_care_history';

    public function index()
    {
        $history = session()->get($this->sessionKey, []);
        if (!is_array($history)) $history = [];

        return view('shop.care.index', compact('history'));
    }

    public function ask(Request $request)
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:300'],
        ]);

        $message = trim($data['message']);

        $history = session()->get($this->sessionKey, []);
        if (!is_array($history)) $history = [];

        $history[] = ['role' => 'user', 'text' => $message];

        $reply = $this->reply($message);

        $history[] = ['role' => 'assistant', 'text' => $reply];

        // keep last 12 messages (6 turns) to avoid huge session
        $history = array_slice($history, -12);

        session()->put($this->sessionKey, $history);

        return redirect()->route('shop.care.index');
    }

    public function clear()
    {
        session()->forget($this->sessionKey);
        return redirect()->route('shop.care.index');
    }

    private function reply(string $message): string
    {
        $msg = mb_strtolower($message);

        // general
        if (str_contains($msg, 'last longer') || str_contains($msg, 'fresh') || str_contains($msg, 'longer')) {
            return "✅ To make flowers last longer: keep them cool, avoid direct sun and heaters, change the water often, clean the vase, and re-trim stems.";
        }

        if (str_contains($msg, 'change the water') || str_contains($msg, 'water') || str_contains($msg, 'vase')) {
            return "💧 Water tip: change water every 1–2 days, rinse the vase, and remove leaves below the waterline to prevent bacteria.";
        }

        if (str_contains($msg, 'cut stems') || str_contains($msg, 'trim') || str_contains($msg, 'stems')) {
            return "✂️ Stem tip: re-cut stems diagonally (1–2 cm) every 1–2 days. Use a sharp knife or scissors for a clean cut.";
        }

        // flower-specific
        if (str_contains($msg, 'rose')) {
            return "🌹 Rose care: fresh water daily, trim stems diagonally, remove leaves below waterline, keep cool, and avoid direct sun.";
        }

        if (str_contains($msg, 'tulip')) {
            return "🌷 Tulip care: keep them cool, use a small amount of water, cut stems straight, and keep them away from fruit (ethylene). Tulips keep growing—leave space!";
        }

        if (str_contains($msg, 'sunflower')) {
            return "🌻 Sunflower care: lots of clean water, re-trim stems, keep the vase clean, and remove leaves below waterline.";
        }

        if (str_contains($msg, 'orchid')) {
            return "🌸 Orchid care (potted): water about once per week, bright spot without harsh direct sun, avoid standing water, and use a pot with drainage.";
        }

        if (str_contains($msg, 'lily') || str_contains($msg, 'lilies')) {
            return "🌼 Lily care: remove pollen carefully (it stains), change water often, keep cool, and remove leaves below waterline.";
        }

        if (str_contains($msg, 'dried') || str_contains($msg, 'dry flowers') || str_contains($msg, 'trocken')) {
            return "🌾 Dried flowers: keep them dry, avoid direct sunlight, and dust gently. No water needed.";
        }

        // fallback
        return "I can help 🌸 Try: “rose care”, “tulip drooping”, “change the water”, or “make flowers last longer”.";
    }
}