<?php

namespace App\Http\Controllers;
use App\Models\Produto;



use Illuminate\Http\Request;

class ProdutoController extends Controller
{
   

    
public function cadastraproduto(Request $request){

      return view("inserir");

    }


 public function salvar_produto(Request $request){

        $model_Produto = new Produto();

        $model_Produto-> preco= $request->preco;
        $model_Produto->descricao = $request->descricao;
        $model_Produto->categoria = $request->categoria;
        $model_Produto->nome = $request-> nome;

        $model_Produto->save();

         return redirect('/noticia');
            
       
    }

}
