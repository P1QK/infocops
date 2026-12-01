@extends('layouts.app')

@section('title', 'แก้ไขคำขอใช้ยา ' . $drugRequest->request_number)

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">แก้ไขคำขออนุมัติใช้ยา: {{ $drugRequest->request_number }}</h1>
            <p class="page-subtitle">
                @if ($drugRequest->status === \App\Models\DrugApprovalRequest::STATUS_REVISION_REQUESTED)
                    คำขอนี้ถูกคณะกรรมการส่งกลับให้แก้ไข — เมื่อกดบันทึก ระบบจะส่งเข้าคิวคณะกรรมการตรวจสอบรอบใหม่ (รอบที่ {{ $drugRequest->review_round + 1 }})
                @else
                    ปรับปรุงรายละเอียดคำขอใช้ยาและข้อมูล DUE
                @endif
            </p>
        </div>
        <div class="page-actions">
            <a href="{{ route('drug-requests.show', $drugRequest) }}" class="btn btn-secondary">กลับหน้ารายละเอียด</a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('drug-requests.update', $drugRequest) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                @include('drug-requests._form')
                <div class="action-group" style="margin-top:22px; padding-top:16px; border-top:1px solid var(--border);">
                    <button type="submit" class="btn btn-primary">
                        {{ $drugRequest->status === \App\Models\DrugApprovalRequest::STATUS_REVISION_REQUESTED ? 'บันทึกและส่งให้คณะกรรมการตรวจสอบอีกครั้ง' : 'บันทึกการแก้ไข' }}
                    </button>
                    <a href="{{ route('drug-requests.show', $drugRequest) }}" class="btn btn-secondary">ยกเลิก</a>
                </div>
            </form>
        </div>
    </div>
@endsection
