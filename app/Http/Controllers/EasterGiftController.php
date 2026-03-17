<?php

namespace App\Http\Controllers;

use App\Models\EasterGift;
use App\Models\User;
use Illuminate\Http\Request;

class EasterGiftController extends Controller
{
    // ==================================
    // 1. LISTAR TODAS AS PRENDAS
    // ==================================
    public function allGifts()
    {
        // O with('user') traz logo o dono da prenda sem precisares de joins
        $gifts = EasterGift::with('user')->get();

        return view('easter_gifts.all_gifts', compact('gifts'));
    }

    // ==================================
    // 2. VER DETALHE / EDITAR
    // ==================================
    public function view($id)
    {
        // Encontra a prenda ou dá erro 404
        $gift = EasterGift::with('user')->findOrFail($id);

        // Vai buscar os utilizadores para a dropdown de edição
        $usersFromDB = User::all();

        return view('easter_gifts.view', compact('gift', 'usersFromDB'));
    }

    // ==================================
    // 3. APAGAR PRENDA
    // ==================================
    public function destroy($id)
    {
        EasterGift::destroy($id);

        return redirect()->route('easter_gifts.all');
    }

    // ==================================
    // 4. EXIBIR FORMULÁRIO DE ADICIONAR
    // ==================================
    public function addGift()
    {
        $usersFromDB = User::all();

        return view('easter_gifts.add_gift', compact('usersFromDB'));
    }

    // ==================================
    // 5. GUARDAR NOVA PRENDA
    // ==================================
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nome_da_prenda' => 'required|string|max:255',
            'valor_previsto' => 'required|numeric|min:0',
            'valor_gasto' => 'nullable|numeric|min:0',
            'user_id' => 'required|exists:users,id',
        ]);

        EasterGift::create($validated);

        return redirect()->route('easter_gifts.all')->with('message', 'Prenda registada com sucesso!');
    }

    // ==================================
    // 6. ATUALIZAR PRENDA EXISTENTE
    // ==================================
    public function updateGift(Request $request)
    {
        // 1. Validação simples
        $request->validate([
            'id' => 'required|exists:easter_gifts,id',
            'nome_da_prenda' => 'required|string|max:255',
            'valor_previsto' => 'required|numeric|min:0',
            'valor_gasto' => 'nullable|numeric|min:0',
            'user_id' => 'required|exists:users,id',
        ]);

        // 2. Update direto
        EasterGift::where('id', $request->id)->update([
            'nome_da_prenda' => $request->nome_da_prenda,
            'valor_previsto' => $request->valor_previsto,
            'valor_gasto' => $request->valor_gasto,
            'user_id' => $request->user_id,
        ]);

        // 3. Redirecionar
        return redirect()->route('easter_gifts.all')->with('message', 'Prenda atualizada com sucesso!');
    }
}
