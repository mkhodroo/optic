<?php

namespace Behin\SimpleWorkflowReport\Controllers\Core;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Behin\SimpleWorkflow\Models\Entities\Marketers;

class MarketersController extends Controller
{
    public function index()
    {
        $marketers = Marketers::orderBy('first_name')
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
        Marketers::create($data);

        return redirect()->back()
            ->with('success', 'بازاریاب با موفقیت ثبت شد.');
    }

    public function update(Request $request, string $marketer): RedirectResponse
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

        Marketers::where('id', $marketer)->update($data);

        return redirect()->back()->with('success', 'اطلاعات بازاریاب به‌روزرسانی شد.');
    }

    public function destroy(string $marketer): RedirectResponse
    {
        Marketers::where('id', $marketer)->delete();

        return redirect()->back()->with('success', 'بازاریاب حذف شد.');
    }
}
