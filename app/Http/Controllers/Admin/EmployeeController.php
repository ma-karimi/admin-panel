<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\EmployeeRequest;
use App\Models\Employee;
use App\Services\QrCodeGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;
use Illuminate\View\View;

class EmployeeController extends Controller
{
    public function __construct(
        private readonly QrCodeGenerator $qrCodeGenerator,
    ) {
        $this->middleware('permission:employees.view|employees.create|employees.edit|employees.delete')->only(['index', 'show', 'qrCode']);
        $this->middleware('permission:employees.create')->only(['create', 'store']);
        $this->middleware('permission:employees.edit')->only(['edit', 'update', 'updateDisplayMode']);
        $this->middleware('permission:employees.delete')->only('destroy');
    }

    public function index(Request $request): View
    {
        $search = trim((string) $request->input('search', ''));
        $displayMode = $request->input('display_mode');
        $status = $request->input('status');

        $employees = Employee::query()
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($sub) use ($search): void {
                    $sub->where('full_name', 'like', "%{$search}%")
                        ->orWhere('job_title', 'like', "%{$search}%")
                        ->orWhere('company_name', 'like', "%{$search}%")
                        ->orWhere('mobile', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when(
                in_array($displayMode, [Employee::DISPLAY_MODE_PAGE, Employee::DISPLAY_MODE_VCF], true),
                fn ($query) => $query->where('display_mode', $displayMode)
            )
            ->when($status !== null && $status !== '', fn ($query) => $query->where('is_active', (bool) ((int) $status)))
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.employees.index', compact('employees', 'search', 'displayMode', 'status'));
    }

    public function create(): View
    {
        $employee = new Employee([
            'display_mode' => Employee::DISPLAY_MODE_PAGE,
            'is_active' => true,
        ]);

        return view('admin.employees.create', compact('employee'));
    }

    public function store(EmployeeRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $employee = Employee::create([
            'full_name' => $validated['full_name'],
            'job_title' => $validated['job_title'] ?? null,
            'company_name' => $validated['company_name'] ?? null,
            'avatar' => Employee::resolveImage($request->file('avatar'), 'employees/avatars'),
            'company_logo' => Employee::resolveImage($request->file('company_logo'), 'employees/logos'),
            'mobile' => $validated['mobile'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'email' => $validated['email'] ?? null,
            'website' => $validated['website'] ?? null,
            'company_address' => $validated['company_address'] ?? null,
            'social_links' => $validated['social_links'] ?? null,
            'notes' => $validated['notes'] ?? null,
            'display_mode' => $validated['display_mode'],
            'is_active' => (bool) ($validated['is_active'] ?? false),
        ]);

        return redirect()
            ->route('dashboard.employees.show', $employee)
            ->with('success', 'کارت تماس کارمند با موفقیت ایجاد شد.');
    }

    public function show(Employee $employee): View
    {
        $qrSvg = $this->qrCodeGenerator->generateForEmployee($employee, 'svg');

        return view('admin.employees.show', compact('employee', 'qrSvg'));
    }

    public function edit(Employee $employee): View
    {
        return view('admin.employees.edit', compact('employee'));
    }

    public function update(EmployeeRequest $request, Employee $employee): RedirectResponse
    {
        $validated = $request->validated();

        $employee->update([
            'full_name' => $validated['full_name'],
            'job_title' => $validated['job_title'] ?? null,
            'company_name' => $validated['company_name'] ?? null,
            'avatar' => Employee::resolveImage(
                $request->file('avatar'),
                'employees/avatars',
                $employee->avatar,
                (bool) ($validated['remove_avatar'] ?? false)
            ),
            'company_logo' => Employee::resolveImage(
                $request->file('company_logo'),
                'employees/logos',
                $employee->company_logo,
                (bool) ($validated['remove_company_logo'] ?? false)
            ),
            'mobile' => $validated['mobile'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'email' => $validated['email'] ?? null,
            'website' => $validated['website'] ?? null,
            'company_address' => $validated['company_address'] ?? null,
            'social_links' => $validated['social_links'] ?? null,
            'notes' => $validated['notes'] ?? null,
            'display_mode' => $validated['display_mode'],
            'is_active' => (bool) ($validated['is_active'] ?? false),
        ]);

        return redirect()
            ->route('dashboard.employees.show', $employee)
            ->with('success', 'اطلاعات کارت تماس کارمند با موفقیت بروزرسانی شد.');
    }

    public function destroy(Employee $employee): RedirectResponse
    {
        $employee->delete();

        return redirect()
            ->route('dashboard.employees.index')
            ->with('success', 'کارت تماس کارمند با موفقیت حذف شد.');
    }

    public function qrCode(Request $request, Employee $employee): Response
    {
        $format = strtolower((string) $request->query('format', 'svg')) === 'png' ? 'png' : 'svg';
        $download = $request->boolean('download');
        $content = $this->qrCodeGenerator->generateForEmployee($employee, $format);

        $headers = [
            'Content-Type' => $format === 'png' ? 'image/png' : 'image/svg+xml',
            'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
        ];

        if ($download) {
            $slug = Str::slug($employee->full_name) ?: 'employee-'.$employee->id;
            $headers['Content-Disposition'] = 'attachment; filename="qr-'.$slug.'.'.$format.'"';
        }

        return response($content, 200, $headers);
    }

    public function updateDisplayMode(Request $request, Employee $employee): RedirectResponse
    {
        $validated = $request->validate([
            'display_mode' => ['required', 'string', 'in:'.Employee::DISPLAY_MODE_PAGE.','.Employee::DISPLAY_MODE_VCF],
        ]);

        $employee->update([
            'display_mode' => $validated['display_mode'],
        ]);

        return back()->with('success', 'حالت نمایش QR Code با موفقیت تغییر یافت.');
    }
}
