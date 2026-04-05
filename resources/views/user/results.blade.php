@extends('mylayout.weblayout')

@section('content')
<div class="container" style="padding-top: 120px; padding-bottom: 50px;">
    <h2 class="text-center mb-4">Competition Results</h2>
    <table class="table table-hover shadow">
        <thead class="bg-dark text-white">
            <tr>
                <th>Topic</th>
                <th>Marks</th>
                <th>Feedback</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($results as $res)
            <tr>
                <td>{{ $res->essay_topic }}</td>
                <td><span class="badge badge-info p-2">{{ $res->marks }} / 100</span></td>
                <td>{{ $res->feedback }}</td>
                <td>
                    @if($res->marks >= 50)
                        <b class="text-success">Passed</b>
                    @else
                        <b class="text-danger">Failed</b>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
