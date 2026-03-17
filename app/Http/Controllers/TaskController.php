<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TaskController extends Controller
{
    // ==================================
    // 1. LISTAR TODAS AS TAREFAS
    // ==================================
    public function allTasks()
    {
        $tasks = DB::table('tasks')
            ->join('users', 'tasks.user_id', '=', 'users.id')
            ->select('tasks.*', 'users.name as user_name')
            ->get();

        return view('tasks.all_tasks', compact('tasks'));
    }

    // ==================================
    // 2. VER DETALHE / EDITAR
    // ==================================
    public function view($id)
    {
        $task = DB::table('tasks')
            ->join('users', 'tasks.user_id', '=', 'users.id')
            ->select('tasks.*', 'users.name as user_name', 'users.email as user_email')
            ->where('tasks.id', $id)
            ->first();

        // Prevenção de erro: se o ID não existir, mostra a página de erro 404
        if (!$task) {
            abort(404);
        }

        // Buscar utilizadores para a dropdown de edição
        $usersFromDB = User::all();

        return view('tasks.view', compact('task', 'usersFromDB'));
    }

    // ==================================
    // 3. APAGAR TAREFA
    // ==================================
    public function destroy($id)
    {
        DB::table('tasks')->where('id', $id)->delete();

        return redirect()->route('tasks.all');
    }

    // ==================================
    // 4. EXIBIR FORMULÁRIO DE ADICIONAR
    // ==================================
    public function addTask()
    {
        $usersFromDB = User::all();

        return view('tasks.add_task', compact('usersFromDB'));
    }

    // ==================================
    // 5. GUARDAR NOVA TAREFA
    // ==================================
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_at' => 'nullable|date',
            'user_id' => 'required|exists:users,id'
        ]);

        $validated['status'] = $request->has('status') ? 1 : 0;

        Task::create($validated);

        return redirect()->route('tasks.all')->with('message', 'Tarefa criada com sucesso!');
    }

    // ==================================
    // 6. ATUALIZAR TAREFA EXISTENTE
    // ==================================
    public function updateTask(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'user_id' => 'required|exists:users,id',
            'status' => 'required|boolean'
        ]);

        Task::where('id', $request->id)->update([
            'name' => $request->name,
            'user_id' => $request->user_id,
            'status' => $request->status
        ]);

        return redirect()->route('tasks.all')->with('message', 'Tarefa atualizada com sucesso!');
    }
}
