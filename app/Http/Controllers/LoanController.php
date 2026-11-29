<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Loan;
use Illuminate\Http\JsonResponse;

class LoanController extends Controller
{
    public function index(): JsonResponse
    {
        $loans = Loan::with(['user', 'bookCopy.book'])->get();

        return response()->json([
            'status' => 'success',
            'data' => $loans,
        ], 200);
    }
}
