@extends('layouts.app')

@section('content')

<div class="card shadow border-0">

    <div class="card-header bg-primary text-white">

        <div class="d-flex justify-content-between align-items-center">

            <h4 class="mb-0">
                📋 รายการบริการ
            </h4>

            <a href="/services/create"
               class="btn btn-light">
               + เพิ่มบริการ
            </a>

        </div>

    </div>

    <div class="card-body">

        <table class="table table-hover align-middle">

            <thead class="table-primary">

                <tr>
                    <th width="120">รหัส</th>
                    <th>ชื่อบริการ</th>
                    <th width="150">ราคา</th>
                    <th width="180">จัดการ</th>
                </tr>

            </thead>

            <tbody>

            @foreach($services as $service)

            <tr>

                <td>
                    <span class="badge bg-secondary">
                        {{ $service->service_code }}
                    </span>
                </td>

                <td>
                    {{ $service->service_name }}
                </td>

                <td>
                    {{ number_format($service->price,2) }}
                </td>

                <td>

                    <a href="/services/edit/{{ $service->id }}"
                       class="btn btn-warning btn-sm">
                       ✏️ แก้ไข
                    </a>

                    <a href="/services/delete/{{ $service->id }}"
                       class="btn btn-danger btn-sm"
                       onclick="return confirm('ยืนยันการลบ ?')">
                       🗑️ ลบ
                    </a>

                </td>

            </tr>

            @endforeach

            </tbody>

        </table>

    </div>

</div>

@endsection