@extends('layouts.app')

@section('title', 'Downloads')

@section('content')
<div class="breadcrumbs">
    <a href="{{ route('home') }}">Home</a> <span></span> <strong>Download</strong>
</div>
<div class="content">
    <h2 class="dTitle dTitle-first"><span>Game e Cliente</span></h2>
    <div class="gameClient flex-s">
        <div class="gameClient-left">
            <h3>Cliente completo</h3>
            <p>Versão {{ config('downloads.version') }} &bull; {{ config('downloads.client_size') }}</p>
            <div class="downloadLinks flex-c-c">
                <a href="{{ config('downloads.client') }}" target="_blank" rel="noopener" class="dLinks google">
                    <img src="{{ asset('images/google-icon.png') }}" alt="Google Drive">
                    <p>Download principal</p>
                </a>
                <a href="{{ config('downloads.mirror1') }}" target="_blank" rel="noopener" class="dLinks dropbox">
                    <img src="{{ asset('images/dropbox-icon.png') }}" alt="Mirror">
                    <p>Mirror</p>
                </a>
                @if(config('downloads.client_sha256'))
                    <div class="dLinks torrent checksum-link">
                        <p>SHA-256</p>
                        <small>{{ config('downloads.client_sha256') }}</small>
                    </div>
                @endif
            </div>
        </div>
        <div class="gameClient-right">
            <h3>Patch / Updater</h3>
            <p>Já possui o jogo? Atualize para a versão atual com nosso patch oficial.</p>
            <a href="{{ config('downloads.patch') }}" target="_blank" rel="noopener" class="button">DOWNLOAD</a>
            @if(config('downloads.patch_sha256'))
                <p class="checksum">SHA-256: {{ config('downloads.patch_sha256') }}</p>
            @endif
        </div>
    </div>

    <h2 class="dTitle"><span>Requisitos do Sistema</span></h2>
    <table class="table-system">
        <thead>
            <tr>
                <td></td>
                <td>Mínimo</td>
                <td>Recomendado</td>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Sistema</td>
                <td>Windows 10 64 bits</td>
                <td>Windows 11 64 bits</td>
            </tr>
            <tr>
                <td>Processador</td>
                <td>Dual-core 2.0 GHz</td>
                <td>Quad-core 3.0+ GHz</td>
            </tr>
            <tr>
                <td>Memória</td>
                <td>4 GB</td>
                <td>8 GB</td>
            </tr>
            <tr>
                <td>Placa de vídeo</td>
                <td>1 GB VRAM</td>
                <td>2 GB VRAM (GTX 960 / RX 460)</td>
            </tr>
            <tr>
                <td>Espaço em disco</td>
                <td>8 GB livres</td>
                <td>SSD recomendado</td>
            </tr>
            <tr>
                <td>Conexão</td>
                <td>5 Mbps</td>
                <td>10 Mbps</td>
            </tr>
        </tbody>
    </table>

    <h2 class="dTitle"><span>Drivers & Utilitários</span></h2>
    <div class="driversBlock flex-s" id="drivers">
        <a href="https://www.nvidia.com/Download/index.aspx" target="_blank" rel="noopener"><img src="{{ asset('images/driver_1.jpg') }}" alt="NVIDIA"></a>
        <a href="https://www.amd.com/en/support" target="_blank" rel="noopener"><img src="{{ asset('images/driver_2.jpg') }}" alt="AMD"></a>
        <a href="https://www.microsoft.com/en-us/download/details.aspx?id=35" target="_blank" rel="noopener"><img src="{{ asset('images/driver_3.jpg') }}" alt="DirectX"></a>
    </div>

    <div class="subBlock subBlock-page">
        <div class="flex-c">
            <span>Precisa de ajuda?</span>
            <a href="{{ route('status') }}" class="subButton" title="Status dos servidores"></a>
        </div>
    </div>
</div>
@endsection
