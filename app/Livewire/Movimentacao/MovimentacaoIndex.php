<?php

namespace App\Livewire\Movimentacao;

use App\Models\Movimentacao;
use Livewire\Component;

class MovimentacaoIndex extends Component
{
    public $search='';

    public function delete($id)
    {
        $movimentacao = Movimentacao::find($id);

        if ($movimentacao != null) {
            $movimentacao->delete();
            session()->flash('success', 'Excluído');
        }
    }

    public function render()
    {
        $movimentacoes = Movimentacao::where('produto_id', 'like', '%' .$this->search. '%')->get(); //pesquisar
        $movimentacoes = Movimentacao::orderby('data_movimentacao', 'desc')->get(); //ordenar em ordem descrescente

        return view('livewire.movimentacao.movimentacao-index', compact('movimentacoes')); //colocar todos os atributos
    }
}
