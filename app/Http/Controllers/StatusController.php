<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StatusController extends Controller
{
    public function index(Request $request)
    {
        $defaultHost = env('STATUS_HOST', '127.0.0.1');
        $defaultPorts = array_values(array_filter(array_map('intval', explode(',', env('STATUS_PORTS', '38101,38111,38121,38161')))));
        $defaultLabels = [
            38101 => 'Auth/Login',
            38111 => 'DB Service',
            38121 => 'Channel 1',
            38161 => 'World/Agent',
        ];

        $host = config('status.host', $defaultHost);
        $ports = config('status.ports', $defaultPorts);
        $labels = config('status.labels', $defaultLabels);

        return view('status', compact('host', 'ports', 'labels'));
    }

    public function check(Request $request)
    {
        $host = $request->query('host', env('STATUS_HOST', '127.0.0.1'));
        $ports = $request->query('ports');
        if (is_string($ports)) {
            $ports = array_filter(array_map('intval', explode(',', $ports)));
        }
        if (!is_array($ports) || empty($ports)) {
            $ports = array_filter(array_map('intval', explode(',', env('STATUS_PORTS', '38101,38111,38121,38161'))));
        }

        $timeout = (float) $request->query('timeout', 0.5);
        $results = [];
        foreach ($ports as $p) {
            $results[$p] = $this->isOpen($host, (int)$p, $timeout);
        }

        return response()->json([
            'host' => $host,
            'statuses' => $results,
        ]);
    }

    private function isOpen(string $host, int $port, float $timeout = 0.5): bool
    {
        $errno = 0; $errstr = '';
        $conn = @fsockopen($host, $port, $errno, $errstr, $timeout);
        if (is_resource($conn)) {
            fclose($conn);
            return true;
        }
        return false;
    }
}
