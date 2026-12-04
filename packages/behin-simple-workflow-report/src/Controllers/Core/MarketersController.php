<?php

namespace Behin\SimpleWorkflowReport\Controllers\Core;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class MarketersController extends Controller
{
    public function index(): View
    {
        $marketers = DB::table('wf_entity_marketers')
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->get();

        return view('SimpleWorkflowReportView::Core.Marketers.index', compact('marketers'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'mobile' => ['required', 'string', 'max:50'],
        ], [], [
            'first_name' => 'نام',
            'last_name' => 'نام خانوادگی',
            'mobile' => 'شماره موبایل',
        ]);

        DB::table('wf_entity_marketers')->insert($data + [
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->back()
            ->with('success', 'بازاریاب با موفقیت ثبت شد.');
    }
}
