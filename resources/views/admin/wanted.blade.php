@extends('layout')
@section('title', 'বাসা চাই ব্যবস্থাপনা | অ্যাডমিন | বাসাভাড়া বিডি')
@section('body')
<div class="wrap page">
    <div class="page-title">
        <div>
            <h1>বাসা চাই পোস্ট ব্যবস্থাপনা</h1>
            <p class="sub">ব্যবহারকারীদের পোস্ট করা বাসার চাহিদাগুলো পর্যালোচনা ও নিয়ন্ত্রণ করুন।</p>
        </div>
        <a class="quiet small" href="{{ route('admin.index') }}">← অ্যাডমিন ড্যাশবোর্ড</a>
    </div>

    <div class="panel table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>শিরোনাম ও এলাকা</th>
                    <th>ধরন / বাজেট</th>
                    <th>পোস্টকারী</th>
                    <th>অবস্থা</th>
                    <th>অবস্থা পরিবর্তন</th>
                </tr>
            </thead>
            <tbody>
                @forelse($posts as $p)
                    <tr>
                        <td>
                            <b>{{ $p->title }}</b><br>
                            <span class="sub">{{ $p->area }}, {{ $p->district }}</span>
                        </td>
                        <td>
                            {{ $p->type }}<br>
                            <span class="sub">সর্বোচ্চ ৳{{ number_format($p->max_budget) }}</span>
                        </td>
                        <td>{{ $p->user->name ?? '—' }}<br><span class="sub">{{ $p->user->phone ?? '—' }}</span></td>
                        <td><span class="pill {{ $p->status }}">{{ config('tolet.wanted_statuses')[$p->status] ?? $p->status }}</span></td>
                        <td>
                            <form method="post" action="{{ route('admin.wanted.status', $p) }}" class="actions">
                                @csrf
                                <select name="status" class="sort">
                                    @foreach(config('tolet.wanted_statuses') as $k => $label)
                                        <option value="{{ $k }}" @selected($p->status === $k)>{{ $label }}</option>
                                    @endforeach
                                </select>
                                <button class="quiet small" type="submit">আপডেট</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" style="text-align:center;padding:30px;">কোনো বাসা চাই পোস্ট নেই।</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($posts->hasPages())
        <div class="pagination">
            @if($posts->previousPageUrl())<a href="{{ $posts->previousPageUrl() }}">আগের পাতা</a>@else<span></span>@endif
            <span>{{ $posts->currentPage() }} / {{ $posts->lastPage() }}</span>
            @if($posts->nextPageUrl())<a href="{{ $posts->nextPageUrl() }}">পরের পাতা</a>@else<span></span>@endif
        </div>
    @endif
</div>
@endsection
