<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    // menamilkan daftar percakapan
    public function index()
    {
        
        $userId = Auth::id();

        // Ambil semua percakapan di mana user ini terlibat (sebagai user_one ATAU user_two)
        $conversations = Conversation::where('user_one_id', $userId)
            ->orWhere('user_two_id', $userId)
            ->with(['userOne', 'userTwo', 'product', 'messages' => function ($query) {
                // Ambil pesan terakhir buat preview
                $query->latest()->limit(1);
            }])
            ->get()
            ->sortByDesc(function($conversation) {
                // Urutkan berdasarkan pesan terakhir (biar yang baru naik ke atas)
                return $conversation->messages->first()->created_at ?? $conversation->created_at;
            });

        return view('chat.index', compact('conversations'));
    }

    // menampilkan isi chat (room)
    public function show(Conversation $conversation)
    {
        // Security: Pastikan yang buka adalah peserta chat
        if ($conversation->user_one_id !== Auth::id() && $conversation->user_two_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        // Load pesan-pesannya
        $conversation->load(['messages.sender', 'product', 'userOne', 'userTwo']);

        // Tentukan siapa lawan chat nya
        $receiver = ($conversation->user_one_id === Auth::id()) 
                    ? $conversation->userTwo 
                    : $conversation->userOne;

        Message::where('conversation_id', $conversation->id)
                ->where('sender_id', '!=', Auth::id())
                ->update(['is_read' => true]);

        return view('chat.show', compact('conversation', 'receiver'));
    }

    // mengirim pesan 
    public function store(Request $request, Conversation $conversation)
    {
        // Security: Pastikan yang ngirim adalah peserta chat
        if ($conversation->user_one_id !== Auth::id() && $conversation->user_two_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        // Validasi input
        $request->validate([
            'body' => 'required|string|max:2000',
        ]);        

        // Simpan pesan baru
        Message::create([
            'conversation_id' => $conversation->id,
            'sender_id' => Auth::id(),
            'body' => $request->body,
        ]);

        return redirect()->route('chat.show', $conversation);
    }

    public function startChat(Product $product)
    {
        $myId = Auth::id();
        $sellerId = $product->user_id;

        // tidak bisa chat sama diri sendiri
        if ($myId == $sellerId) {
            return redirect()->back()->with('error', 'You cannot start a chat with yourself.');
        }

        // Cek: Apakah udah pernah chat soal barang ini sebelumnya?
        $conversation = Conversation::where('product_id', $product->id)
            ->where(function($q) use ($myId, $sellerId) {
                $q->where('user_one_id', $myId)->where('user_two_id', $sellerId)
                  ->orWhere('user_one_id', $sellerId)->where('user_two_id', $myId);
            })
            ->first();

        // Kalau belum ada, buat baru
        if (!$conversation) {
            $conversation = Conversation::create([
                'user_one_id' => $myId,
                'user_two_id' => $sellerId,
                'product_id' => $product->id,
            ]);
        }

        return redirect()->route('chat.show', $conversation);
    }
}
