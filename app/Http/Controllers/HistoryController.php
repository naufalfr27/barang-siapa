<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HistoryController extends Controller
{
    public function index()
    {
        $transactions = Auth::user()->transactions()->with('transactionDetails.product')->latest()->get();

        return view('histories.index', compact('transactions'));
    }
}
