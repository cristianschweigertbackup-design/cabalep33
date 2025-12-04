@extends('layouts.app')

@section('title', 'Rankings')

@section('content')
<div class="breadcrumbs">
    <a href="{{ route('home') }}">Home</a> <span></span> <strong>Rankings</strong>
</div>
<div class="content">
    <div class="rankingTabs flex">
        @foreach($groups as $key => $label)
            <div class="rang-button {{ $activeGroup === $key ? 'active' : '' }}">
                <a href="{{ route('rankings', ['group' => $key, 'metric' => $activeMetric]) }}">{{ $label }}</a>
            </div>
        @endforeach
    </div>

    <div class="rankingTabs flex metricTabs">
        @foreach($metrics as $key => $label)
            <div class="rang-button tab-button {{ $activeMetric === $key ? 'active' : '' }}">
                <a href="{{ route('rankings', ['group' => $activeGroup, 'metric' => $key]) }}">{{ $label }}</a>
            </div>
        @endforeach
    </div>

    <div class="rangBlock tab-block active" id="topPlayers">
        <div class="topFtable flex-s">
            @foreach($rows->take(3) as $i => $row)
                <div class="topFtableBlock flex">
                    <div class="numberIcon {{ ['numberIcon-first','numberIcon-second','numberIcon-third'][$i] ?? 'numberIcon-first' }}"></div>
                    <div class="topInfo flex-c-c">
                        <img src="{{ asset('images/ava_' . (($i % 3) + 1) . '.png') }}" alt="Top {{ $i+1 }}">
                        <div class="topInfoText">
                            <div class="topOnline" {!! $i === 0 ? '' : 'style="display:none;"' !!}>[online]</div>
                            <div class="topNick">
                                <a href="#">{{ $row['name'] }}</a> <span>(Lv {{ $row['level'] }})</span>
                            </div>
                            <div class="topClass">
                                <span>{{ $row['class'] }}</span>
                                <span>{{ number_format($row['power'] ?? $row['alz'] ?? 0) }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="rangTable">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nome</th>
                        <th>Classe</th>
                        <th>Guilda</th>
                        <th>Level</th>
                        <th>Poder</th>
                        <th>Alz</th>
                        <th>WEXP</th>
                        <th>Tempo</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($rows as $row)
                        <tr>
                            <td>{{ $row['rank'] }}</td>
                            <td>{{ $row['name'] }}</td>
                            <td>{{ $row['class'] }}</td>
                            <td>{{ $row['guild'] }}</td>
                            <td>{{ $row['level'] }}</td>
                            <td>{{ number_format($row['power'] ?? 0) }}</td>
                            <td>{{ number_format($row['alz'] ?? 0) }}</td>
                            <td>{{ number_format($row['wexp'] ?? 0) }}</td>
                            <td>{{ $row['tempo'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
