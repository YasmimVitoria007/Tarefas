<?php

namespace App\Http\Controllers;

use App\Models\Tarefa;
use Illuminate\Http\Request;

class TarefaController extends Controller
{
    public function index() {
        $tarefas = Tarefa::all();
        return response()->json($tarefas);
    }
    public function store(Request $request) {
        $tarefa = Tarefa::create([
            'nome'=> $request->nome,
            'data_hora'=> $request->data_hora,
            'descricao'=> $request->descricao,
        ]);
        return response()->json($tarefa);

    }
    public function update(Request $request) {
        //Buscar a tarefa que será aualizar
        $tarefa = Tarefa::find($request->id); // diferença do show é que essa usa return pra encontrar e não a variavel direto
        if($tarefa == null){
            return response()->json([
                'erro'=> 'Tarefa não encontrada'
            ]);
            //Verificar se os campos existem na request
            if(isset($request->nome)) {
               $tarefa->nome = $request->nome;
            }
             if(isset($request->nome)) {
               $tarefa->data_hora = $request->data_hora;
            }
             if(isset($request->nome)) {
               $tarefa->descricao = $request->descricao;
            }  
        }
        $tarefa->update();
        return response()->json([
            'mensagem'=> 'atualizada'
        ]);

    }
    public function show($id) {
        //select *from tarefas where id = 1
        $tarefa = Tarefa::find($id);
        // verifica se a tarefa existe ou se a variavel tarefa é nula
        if ($tarefa == null){
            return response()->json([
                'erro'=> 'Tarefa não encontrada'
            ]);
        }
        return response()->json($tarefa);

    }
    public function delete($id) {
        $tarefa = Tarefa::find($id);
        if ($tarefa == null){
            return response()->json([
                'erro'=> 'tarefa não encontrada'
            ]);
        }
        $tarefa->delete();
        return response()->json([
            'mensagem'=> 'excluido'
        ]);
    }
}
