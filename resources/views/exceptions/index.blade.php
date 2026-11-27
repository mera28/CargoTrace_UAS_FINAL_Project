@extends('layouts.app')

@section('title', 'Exceptions Directory')
@section('header-title', 'Exceptions & Customs Holds')
@section('header-subtitle', 'Operational disruption logs, risk incidents, and customs clearance holds across global consignments')

@section('content')
<div class="space-y-6">

    <!-- Top Action & Overview Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-lg font-bold text-slate-900 tracking-tight">Active Exceptions & Incidents</h2>
            <p class="text-xs text-slate-500">
                Prioritized queue of operational deviations, port congestions, and customs clearance holds
            </p>
        </div>

        <div class="flex items-center space-x-2">
            <span class="inline-flex items-center space-x-1.5 px-3 py-1.5 rounded-xl bg-white border border-slate-300 shadow-xs text-xs font-semibold text-slate-700">
                <span class="w-2 h-2 rounded-full {{ $openExceptionsCount > 0 ? 'bg-rose-500 animate-ping' : 'bg-emerald-500' }}"></span>
                <span>{{ $openExceptionsCount }} Unresolved Incident{{ $openExceptionsCount !== 1 ? 's' : '' }}</span>
            </span>
        </div>
    </div>

    <!-- 4 Metric KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- 1. Total Incidents -->
        <div class="bg-white rounded-2xl p-5 border border-slate-300 shadow-md flex items-center space-x-4">
            <div class="w-12 h-12 rounded-xl bg-slate-100 text-slate-700 flex items-center justify-center flex-shrink-0 border border-slate-200">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            </div>
            <div class="min-w-0">
                <div class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Total Incidents</div>
                <div class="text-2xl font-black text-slate-900 mt-0.5">{{ number_format($totalExceptionsCount) }}</div>
                <div class="text-[10px] text-slate-500 mt-0.5">Historical Logs</div>
            </div>
        </div>

        <!-- 2. Open Holds -->
        <div class="bg-white rounded-2xl p-5 border border-slate-300 shadow-md flex items-center space-x-4">
            <div class="w-12 h-12 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center flex-shrink-0 border border-rose-100">
                <svg class="w-6 h-6 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            </div>
            <div class="min-w-0">
                <div class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Open Holds</div>
                <div class="text-2xl font-black text-rose-600 mt-0.5">{{ number_format($openExceptionsCount) }}</div>
                <div class="text-[10px] text-slate-500 mt-0.5">Immediate Priority</div>
            </div>
        </div>

        <!-- 3. Investigating -->
        <div class="bg-white rounded-2xl p-5 border border-slate-300 shadow-md flex items-center space-x-4">
            <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center flex-shrink-0 border border-amber-100">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>
            <div class="min-w-0">
                <div class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Under Review</div>
                <div class="text-2xl font-black text-amber-600 mt-0.5">{{ number_format($investigatingExceptionsCount) }}</div>
                <div class="text-[10px] text-slate-500 mt-0.5">Operator In Progress</div>
            </div>
        </div>

        <!-- 4. Resolved -->
        <div class="bg-white rounded-2xl p-5 border border-slate-300 shadow-md flex items-center space-x-4">
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center flex-shrink-0 border border-emerald-100">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div class="min-w-0">
                <div class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Resolved</div>
                <div class="text-2xl font-black text-emerald-600 mt-0.5">{{ number_format($resolvedExceptionsCount) }}</div>
                <div class="text-[10px] text-slate-500 mt-0.5">Cleared & Completed</div>
            </div>
        </div>
    </div>

    <!-- Search & Filter Card -->
    <div class="bg-white rounded-2xl border border-slate-300 shadow-md p-5">
        <form method="GET" action="{{ route('exceptions.index') }}" class="space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
                <!-- Search Keyword -->
                <div class="lg:col-span-2">
                    <label class="block text-[11px] font-semibold text-slate-500 uppercase tracking-wider mb-1">Search Incidents</label>
                    <div class="relative">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Shipment No / Exception Type / Notes..."
                            class="w-full pl-8 pr-3 py-2 bg-slate-50 border border-slate-300 rounded-lg text-xs text-slate-800 placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-ocean-500">
                        <svg class="w-4 h-4 text-slate-400 absolute left-2.5 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                </div>

                <!-- Status Filter -->
                <div>
                    <label class="block text-[11px] font-semibold text-slate-500 uppercase tracking-wider mb-1">Resolution Status</label>
                    <select name="status" class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-lg text-xs text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-ocean-500">
                        <option value="">All Statuses</option>
                        <option value="OPEN" {{ request('status') === 'OPEN' ? 'selected' : '' }}>Open & Investigating</option>
                        <option value="INVESTIGATING" {{ request('status') === 'INVESTIGATING' ? 'selected' : '' }}>Investigating Only</option>
                        <option value="RESOLVED" {{ request('status') === 'RESOLVED' ? 'selected' : '' }}>Resolved Only</option>
                    </select>
                </div>

                <!-- Exception Type Filter -->
                <div>
                    <label class="block text-[11px] font-semibold text-slate-500 uppercase tracking-wider mb-1">Disruption Type</label>
                    <select name="type" class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-lg text-xs text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-ocean-500">
                        <option value="">All Disruption Types</option>
                        @foreach($exceptionTypes as $type)
                            <option value="{{ $type }}" {{ request('type') === $type ? 'selected' : '' }}>{{ $type }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Filter Actions -->
                <div class="flex items-end space-x-2">
                    <button type="submit" class="flex-1 px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white rounded-lg text-xs font-semibold shadow-sm transition-colors flex items-center justify-center space-x-1.5">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                        <span>Apply</span>
                    </button>
                    <a href="{{ route('exceptions.index') }}" class="px-3 py-2 border border-slate-300 text-slate-700 rounded-lg text-xs font-semibold hover:bg-slate-100 transition-colors">
                        Reset
                    </a>
                </div>
            </div>
        </form>
    </div>

    <!-- Exceptions Table -->
    <div class="bg-white rounded-2xl border border-slate-300 shadow-md overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-900 text-white font-semibold uppercase tracking-wider text-[11px]">
                    <tr>
                        <th class="px-6 py-4 whitespace-nowrap text-white">Shipment No.</th>
                        <th class="px-6 py-4 whitespace-nowrap text-white">Exception Type</th>
                        <th class="px-6 py-4 whitespace-nowrap text-white">Severity & Status</th>
                        <th class="px-6 py-4 text-white">Incident Notes / Description</th>
                        <th class="px-6 py-4 whitespace-nowrap text-white">Reported At</th>
                        <th class="px-6 py-4 text-right whitespace-nowrap text-white">Quick Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 text-slate-700 bg-white">
                    @forelse($exceptions as $exc)
                        <tr class="hover:bg-sky-50 even:bg-slate-50/80 transition-colors {{ $exc->status === 'OPEN' ? 'bg-rose-50/20' : ($exc->status === 'INVESTIGATING' ? 'bg-amber-50/20' : '') }}">
                            <!-- Shipment Number -->
                            <td class="px-6 py-4 font-mono font-bold whitespace-nowrap">
                                @if($exc->shipment)
                                    <a href="{{ route('shipments.show', $exc->shipment) }}" class="text-ocean-600 hover:text-ocean-700 hover:underline flex items-center space-x-1.5">
                                        <span>{{ $exc->shipment->shipment_number }}</span>
                                        <svg class="w-3.5 h-3.5 text-ocean-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                    </a>
                                    <div class="text-[10px] text-slate-500 font-sans font-normal mt-0.5">
                                        {{ $exc->shipment->originLocation->code ?? 'N/A' }} &rarr; {{ $exc->shipment->destinationLocation->code ?? 'N/A' }} &bull; {{ $exc->shipment->carrier->name ?? 'Carrier' }}
                                    </div>
                                @else
                                    <span class="text-slate-400">Shipment #{{ $exc->shipment_id }}</span>
                                @endif
                            </td>

                            <!-- Exception Type Badge -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                @php
                                    $typeColors = [
                                        'CUSTOMS_HOLD' => 'bg-rose-100 text-rose-800 border-rose-300',
                                        'WEATHER_DELAY' => 'bg-sky-100 text-sky-800 border-sky-300',
                                        'PORT_CONGESTION' => 'bg-amber-100 text-amber-800 border-amber-300',
                                        'DAMAGED' => 'bg-rose-100 text-rose-800 border-rose-300',
                                        'MISROUTED' => 'bg-purple-100 text-purple-800 border-purple-300',
                                        'DOCUMENTATION_ISSUE' => 'bg-orange-100 text-orange-800 border-orange-300',
                                    ];
                                    $badgeClass = $typeColors[$exc->exception_type] ?? 'bg-slate-100 text-slate-800 border-slate-300';
                                @endphp
                                <span class="px-2.5 py-1 rounded-lg text-[11px] font-extrabold border {{ $badgeClass }} flex items-center space-x-1.5 w-max">
                                    @if(in_array($exc->exception_type, ['CUSTOMS_HOLD', 'DAMAGED']))
                                        <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                    @elseif($exc->exception_type === 'WEATHER_DELAY')
                                        <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 00-9.78 2.096A4.001 4.001 0 003 15z"/></svg>
                                    @else
                                        <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    @endif
                                    <span>{{ $exc->exception_type }}</span>
                                </span>
                            </td>

                            <!-- Severity & Status -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center space-x-2">
                                    <!-- Status -->
                                    @if($exc->status === 'RESOLVED')
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-emerald-100 text-emerald-800 border border-emerald-300 flex items-center space-x-1">
                                            <svg class="w-3 h-3 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                            <span>RESOLVED</span>
                                        </span>
                                    @elseif($exc->status === 'INVESTIGATING')
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-amber-100 text-amber-800 border border-amber-300 flex items-center space-x-1">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                            <span>INVESTIGATING</span>
                                        </span>
                                    @else
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-rose-100 text-rose-800 border border-rose-300 flex items-center space-x-1">
                                            <span class="w-1.5 h-1.5 rounded-full bg-rose-500 animate-ping"></span>
                                            <span>OPEN</span>
                                        </span>
                                    @endif

                                    <!-- Severity -->
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $exc->severity === 'HIGH' ? 'bg-rose-50 text-rose-700 border border-rose-200' : ($exc->severity === 'MEDIUM' ? 'bg-amber-50 text-amber-700 border border-amber-200' : 'bg-slate-100 text-slate-700 border border-slate-200') }}">
                                        {{ $exc->severity }}
                                    </span>
                                </div>
                            </td>

                            <!-- Description -->
                            <td class="px-6 py-4">
                                <p class="text-xs text-slate-800 leading-relaxed max-w-md font-medium">
                                    {{ $exc->description }}
                                </p>
                            </td>

                            <!-- Reported At & By -->
                            <td class="px-6 py-4 text-[11px] whitespace-nowrap">
                                <div class="font-bold text-slate-900">{{ $exc->detected_at->format('d M Y - H:i') }} UTC</div>
                                <div class="text-slate-500 font-medium">
                                    By: {{ $exc->reporter->name ?? 'Operations Staff' }}
                                </div>
                                @if($exc->resolved_at)
                                    <div class="text-emerald-700 font-semibold text-[10px] mt-0.5">
                                        Cleared: {{ $exc->resolved_at->format('d M Y - H:i') }}
                                    </div>
                                @endif
                            </td>

                            <!-- Quick Action: Resolve / View -->
                            <td class="px-6 py-4 text-right space-x-2 whitespace-nowrap">
                                @if($exc->status === 'OPEN')
                                    <form action="{{ route('exceptions.status.update', $exc) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="INVESTIGATING">
                                        <button type="submit" class="inline-flex items-center px-2.5 py-1.5 rounded-lg border border-amber-300 bg-amber-50 text-amber-800 hover:bg-amber-100 transition-colors font-bold text-xs shadow-xs">
                                            <span>Investigate</span>
                                        </button>
                                    </form>
                                @endif

                                @if($exc->status !== 'RESOLVED')
                                    <form action="{{ route('exceptions.status.update', $exc) }}" method="POST" class="inline" onsubmit="return confirm('Confirm resolution for incident #{{ $exc->id }} on shipment {{ $exc->shipment->shipment_number ?? '' }}?');">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="RESOLVED">
                                        <button type="submit" class="inline-flex items-center space-x-1.5 px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white transition-colors font-bold text-xs shadow-sm">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                            <span>Resolve</span>
                                        </button>
                                    </form>
                                @else
                                    <span class="inline-flex items-center space-x-1 px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-800 border border-emerald-200 text-[11px] font-bold">
                                        <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                        <span>Resolved</span>
                                    </span>
                                @endif

                                @if($exc->shipment)
                                    <a href="{{ route('shipments.show', $exc->shipment) }}" class="inline-flex items-center px-2.5 py-1.5 rounded-lg border border-slate-300 bg-white text-slate-700 hover:bg-slate-100 hover:text-slate-900 transition-colors font-semibold shadow-xs">
                                        <span>Details</span>
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-slate-400">
                                <div class="flex flex-col items-center justify-center space-y-2">
                                    <svg class="w-10 h-10 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    <span class="font-bold text-slate-700">No Exceptions Found</span>
                                    <span class="text-xs text-slate-500">All consignments are operating smoothly without active disruption flags.</span>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($exceptions->hasPages())
            <div class="px-6 py-4 border-t border-slate-200 bg-slate-50/50">
                {{ $exceptions->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
