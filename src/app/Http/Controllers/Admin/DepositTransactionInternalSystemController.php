<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DepositTransactionInternalSystemController extends Controller
{
    protected TransactionInternalSystemController $internalSystemController;

    private $user;

    public function __construct(TransactionInternalSystemController $internalSystemController)
    {
        $this->user = auth()->user();
        $this->internalSystemController = $internalSystemController;
    }

    public function index(Request $request)
    {
        return $this->internalSystemController->index($request, 'Deposit');
    }

    public function show($id)
    {
        return $this->internalSystemController->show($id, 'Deposit');
    }

    public function update(Request $request, $id)
    {
        abort_if(!$this->user->can('edit-deposit_transaction_internal_systems'), 403);

        return $this->internalSystemController->update($request, $id, 'Deposit');
    }
}
