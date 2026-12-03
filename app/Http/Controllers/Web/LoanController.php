<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Loan;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    public function index(Request $request)
    {
        if ($request->expectsJson()) {
            $loans = Loan::with(['user', 'bookCopy.book'])->get();

            return response()->json([
                'status' => 'success',
                'data' => $loans,
            ], 200);
        }

        return app(LibraryController::class)->index('loans');
    }
}
