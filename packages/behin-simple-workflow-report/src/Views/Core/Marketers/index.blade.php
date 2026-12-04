@extends('behin-layouts.app')

@section('title', 'مدیریت بازاریابان')

@section('content')
    <div class="container-fluid">
        <div class="row align-items-center mb-4">
            <div class="col-sm-8">
                <h1 class="h3 mb-1 font-weight-bold">بازاریابان</h1>
                <p class="text-muted mb-0">فهرست بازاریابان و اطلاعات تماس آن‌ها</p>
            </div>
            <div class="col-sm-4 text-sm-left mt-3 mt-sm-0">
                <span class="badge badge-primary p-2">{{ number_format($marketers->count()) }} بازاریاب</span>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fa fa-check-circle ml-1"></i>{{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="بستن"><span aria-hidden="true">&times;</span></button>
            </div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                <i class="fa fa-exclamation-circle ml-1"></i>{{ $errors->first() }}
            </div>
        @endif

        <div class="row">
            @if (access('ثبت بازاریاب'))
            <div class="col-lg-4 mb-4">
                <div class="card h-100">
                    <div class="card-header d-flex align-items-center">
                        <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-primary text-white ml-2" style="width:36px;height:36px">
                            <i class="fa fa-user-plus"></i>
                        </span>
                        <div>
                            <h2 class="h6 mb-0 font-weight-bold">افزودن بازاریاب</h2>
                            <small class="text-muted">اطلاعات فرد جدید را وارد کنید</small>
                        </div>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('simpleWorkflowReport.marketers.store') }}">
                            @csrf
                            <div class="form-group">
                                <label for="first_name">نام <span class="text-danger">*</span></label>
                                <input id="first_name" name="first_name" value="{{ old('first_name') }}" required maxlength="100" class="form-control" placeholder="نام بازاریاب">
                            </div>
                            <div class="form-group">
                                <label for="last_name">نام خانوادگی <span class="text-danger">*</span></label>
                                <input id="last_name" name="last_name" value="{{ old('last_name') }}" required maxlength="100" class="form-control" placeholder="نام خانوادگی بازاریاب">
                            </div>
                            <div class="form-group">
                                <label for="mobile">شماره موبایل <span class="text-danger">*</span></label>
                                <input id="mobile" name="mobile" value="{{ old('mobile') }}" required maxlength="50" class="form-control" placeholder="09xxxxxxxxx" dir="ltr">
                            </div>
                            <button type="submit" class="btn btn-primary btn-block">
                                <i class="fa fa-plus ml-1"></i>ثبت بازاریاب
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @endif

            <div class="{{ access('ثبت بازاریاب') ? 'col-lg-8' : 'col-12' }} mb-4">
                <div class="card h-100">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <div>
                            <h2 class="h6 mb-1 font-weight-bold">فهرست بازاریابان</h2>
                            <small class="text-muted">نام و شماره تماس ثبت‌شده</small>
                        </div>
                        <i class="fa fa-users text-primary fa-lg"></i>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th class="text-center" style="width:64px">ردیف</th>
                                        <th>نام</th>
                                        <th>نام خانوادگی</th>
                                        <th>شماره موبایل</th>
                                        @if (access('ویرایش بازاریاب') || access('حذف بازاریاب'))
                                            <th class="text-center">عملیات</th>
                                        @endif
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($marketers as $marketer)
                                        <tr>
                                            <td class="text-center text-muted">{{ $loop->iteration }}</td>
                                            @if (access('ویرایش بازاریاب'))
                                                <td>
                                                    <input form="edit-marketer-{{ $marketer->id }}" name="first_name" value="{{ $marketer->first_name }}" required maxlength="100" class="form-control form-control-sm">
                                                </td>
                                                <td>
                                                    <input form="edit-marketer-{{ $marketer->id }}" name="last_name" value="{{ $marketer->last_name }}" required maxlength="100" class="form-control form-control-sm">
                                                </td>
                                                <td>
                                                    <input form="edit-marketer-{{ $marketer->id }}" name="mobile" value="{{ $marketer->mobile }}" required maxlength="50" dir="ltr" class="form-control form-control-sm">
                                                </td>
                                            @else
                                                <td class="font-weight-bold">{{ $marketer->first_name }}</td>
                                                <td>{{ $marketer->last_name }}</td>
                                                <td dir="ltr" class="text-right">{{ $marketer->mobile }}</td>
                                            @endif
                                            @if (access('ویرایش بازاریاب') || access('حذف بازاریاب'))
                                                <td class="text-center text-nowrap">
                                                    @if (access('ویرایش بازاریاب'))
                                                        <form id="edit-marketer-{{ $marketer->id }}" method="POST" action="{{ route('simpleWorkflowReport.marketers.update', $marketer->id) }}" class="d-inline">
                                                            @csrf
                                                            @method('PUT')
                                                        </form>
                                                        <button form="edit-marketer-{{ $marketer->id }}" type="submit" class="btn btn-sm btn-outline-primary" title="ذخیره ویرایش">
                                                            <i class="fa fa-save"></i>
                                                        </button>
                                                    @endif
                                                    @if (access('حذف بازاریاب'))
                                                        <form method="POST" action="{{ route('simpleWorkflowReport.marketers.destroy', $marketer->id) }}" class="d-inline" onsubmit="return confirm('از حذف این بازاریاب مطمئن هستید؟')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="حذف بازاریاب">
                                                                <i class="fa fa-trash"></i>
                                                            </button>
                                                        </form>
                                                    @endif
                                                </td>
                                            @endif
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="{{ access('ویرایش بازاریاب') || access('حذف بازاریاب') ? 5 : 4 }}" class="text-center py-5">
                                                <i class="fa fa-users fa-2x text-muted mb-3 d-block"></i>
                                                <span class="text-muted">هنوز بازاریابی ثبت نشده است.</span>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
