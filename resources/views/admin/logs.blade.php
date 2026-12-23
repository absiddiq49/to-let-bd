@extends('layout')
@section('title', 'মডারেশন কার্যক্রম লগ | বাসাভাড়া বিডি')
@section('body')
<div class="wrap page">
    <div class="page-title">
        <div>
            <h1>মডারেশন কার্যক্রম লগ</h1>
            <p class="sub">অনুমোদন, বাতিল, যাচাইকৃত ব্যাজ, ফিচার্ড ও রিপোর্ট নিষ্পত্তির সম্পূর্ণ ইতিহাস।</p>
        </div>
        <a class="quiet small" href="{{ route('admin.index') }}">← ড্যাশবোর্ড</a>
    </div>
    <div class="panel table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>সময়</th>
                    <th>অ্যাডমিন</th>
                    <th>বিজ্ঞাপন</th>
                    <th>কার্যক্রম</th>
                    <th>মন্তব্য</th>
                </tr>
            </thead>
            <tbody>
                @php($actionLabels = [
                    'approve' => 'অনুমোদন',
                    'reject' => 'বাতিল',
                    'resolve-report' => 'রিপোর্ট নিষ্পত্তি',
                    'verify' => 'ভেরিফাইড যুক্ত',
                    'unverify' => 'ভেরিফাইড সরানো',
                    'feature' => 'ফিচার্ড যুক্ত',
                    'unfeature' => 'ফিচার্ড সরানো',
                ])
                @forelse($logs as $log)
                    <tr>
                        <td>{{ $log->created_at->format('d-m-Y H:i') }}</td>
                        <td>{{ $log->admin?->name ?? '—' }}</td>
                        <td>{{ $log->listing?->display_title ?? 'মুছে ফেলা হয়েছে' }}</td>
                        <td><span class="pill approved">{{ $actionLabels[$log->action] ?? $log->action }}</span></td>
                        <td>{{ $log->note }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" style="text-align:center;padding:30px;">কোনো কার্যক্রম নেই।</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($logs->hasPages())
        <div class="pagination">
            @if($logs->previousPageUrl())<a href="{{ $logs->previousPageUrl() }}">আগের পাতা</a>@else<span></span>@endif
            <span>{{ $logs->currentPage() }} / {{ $logs->lastPage() }}</span>
            @if($logs->nextPageUrl())<a href="{{ $logs->nextPageUrl() }}">পরের পাতা</a>@else<span></span>@endif
        </div>
    @endif
</div>
@endsection
