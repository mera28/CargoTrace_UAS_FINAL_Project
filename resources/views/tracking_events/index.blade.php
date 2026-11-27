@extends('layouts.app')

@section('title', 'Tracking Events Directory')
@section('header-title', 'Tracking Events')
@section('header-subtitle', 'Comprehensive chronological audit trail of all waypoint milestones across global consignments')

@section('content')
<div class="space-y-6">

    <!-- Top Action & Overview Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-lg font-bold text-slate-900 tracking-tight">Waypoint Tracking History</h2>
            <p class="text-xs text-slate-500">
                Audited milestone events recorded across the Southeast Asia &rarr; Europe maritime trade corridor
            </p>
        </div>

        <div class="flex items-center space-x-2">
            <span class="inline-flex items-center space-x-1.5 px-3 py-1.5 rounded-xl bg-white border border-slate-300 shadow-xs text-xs font-semibold text-slate-700">
                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                <span>Telemetry Feed Active</span>
            </span>
        </div>
    </div>

    <!-- Search & Filter Card -->
    <div class="bg-white rounded-2xl border border-slate-300 shadow-md p-5">
        <form method="GET" action="{{ route('tracking-events.index') }}" class="space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <!-- Search Keyword -->
                <div class="lg:col-span-2">
                    <label class="block text-[11px] font-semibold text-slate-500 uppercase tracking-wider mb-1">Search Events</label>
                    <div class="relative">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Shipment No / Location / Description..."
                            class="w-full pl-8 pr-3 py-2 bg-slate-50 border border-slate-300 rounded-lg text-xs text-slate-800 placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-ocean-500">
                        <svg class="w-4 h-4 text-slate-400 absolute left-2.5 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                </div>

                <!-- Status Filter -->
                <div>
                    <label class="block text-[11px] font-semibold text-slate-500 uppercase tracking-wider mb-1">Milestone Status</label>
                    <select name="status" class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-lg text-xs text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-ocean-500">
                        <option value="">All Milestone Statuses</option>
                        @foreach($validStatuses as $st)
                            <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ $st }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Filter Actions -->
                <div class="flex items-end space-x-2">
                    <button type="submit" class="flex-1 px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white rounded-lg text-xs font-semibold shadow-sm transition-colors flex items-center justify-center space-x-1.5">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                        <span>Apply Filter</span>
                    </button>
                    <a href="{{ route('tracking-events.index') }}" class="px-3 py-2 border border-slate-300 text-slate-700 rounded-lg text-xs font-semibold hover:bg-slate-100 transition-colors">
                        Reset
                    </a>
                </div>
            </div>
        </form>
    </div>

    <!-- Tracking Events Table -->
    <div class="bg-white rounded-2xl border border-slate-300 shadow-md overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-900 text-white font-semibold uppercase tracking-wider text-[11px]">
                    <tr>
                        <th class="px-6 py-4 whitespace-nowrap text-white">Shipment No.</th>
                        <th class="px-6 py-4 whitespace-nowrap text-white">Status Milestone</th>
                        <th class="px-6 py-4 whitespace-nowrap text-white">Location & GPS Coordinates</th>
                        <th class="px-6 py-4 text-white">Description</th>
                        <th class="px-6 py-4 whitespace-nowrap text-white">Recorded By</th>
                        <th class="px-6 py-4 whitespace-nowrap text-white">Timestamp (UTC)</th>
                        <th class="px-6 py-4 text-right whitespace-nowrap text-white">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 text-slate-700 bg-white">
                    @forelse($trackingEvents as $ev)
                        <tr class="hover:bg-sky-50 even:bg-slate-50/80 transition-colors">
                            <!-- Shipment Number -->
                            <td class="px-6 py-4 font-mono font-bold whitespace-nowrap">
                                @if($ev->shipment)
                                    <a href="{{ route('shipments.show', $ev->shipment) }}" class="text-ocean-600 hover:text-ocean-700 hover:underline flex items-center space-x-1.5">
                                        <span>{{ $ev->shipment->shipment_number }}</span>
                                        <svg class="w-3.5 h-3.5 text-ocean-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                    </a>
                                    <span class="text-[10px] text-slate-500 font-sans font-normal">
                                        {{ $ev->shipment->originLocation->code ?? 'N/A' }} &rarr; {{ $ev->shipment->destinationLocation->code ?? 'N/A' }}
                                    </span>
                                @else
                                    <span class="text-slate-400">Shipment #{{ $ev->shipment_id }}</span>
                                @endif
                            </td>

                            <!-- Status Milestone Badge -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($ev->status === 'DELIVERED')
                                    <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                        DELIVERED
                                    </span>
                                @elseif($ev->status === 'IN_TRANSIT')
                                    <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-sky-100 text-sky-800 border border-sky-200 flex items-center space-x-1 w-max">
                                        <span class="w-1.5 h-1.5 rounded-full bg-sky-500 animate-pulse"></span>
                                        <span>IN TRANSIT</span>
                                    </span>
                                @elseif($ev->status === 'PICKED_UP')
                                    <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-indigo-100 text-indigo-800 border border-indigo-200">
                                        PICKED UP
                                    </span>
                                @elseif($ev->status === 'BOOKED')
                                    <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-purple-100 text-purple-800 border border-purple-200">
                                        BOOKED
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-slate-100 text-slate-800 border border-slate-300">
                                        {{ $ev->status }}
                                    </span>
                                @endif
                            </td>

                            <!-- Location & Coordinates -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="font-bold text-slate-900 flex items-center space-x-1.5">
                                    <svg class="w-3.5 h-3.5 text-ocean-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    <span>{{ $ev->location_name }}</span>
                                </div>
                                <div class="text-[10px] text-slate-500 font-mono mt-0.5">
                                    @if(!is_null($ev->latitude) && !is_null($ev->longitude))
                                        {{ number_format($ev->latitude, 4) }}, {{ number_format($ev->longitude, 4) }}
                                    @else
                                        <span class="text-slate-400 italic">No GPS coordinates logged</span>
                                    @endif
                                </div>
                            </td>

                            <!-- Description -->
                            <td class="px-6 py-4">
                                <p class="text-xs text-slate-700 leading-relaxed max-w-md line-clamp-2">
                                    {{ $ev->description }}
                                </p>
                            </td>

                            <!-- Recorded By -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="font-semibold text-slate-900">{{ $ev->recorder->name ?? 'System Automated' }}</div>
                                <div class="text-[10px] text-slate-500 font-mono">
                                    {{ $ev->recorder ? strtoupper($ev->recorder->role) : 'SYSTEM' }}
                                </div>
                            </td>

                            <!-- Timestamp -->
                            <td class="px-6 py-4 text-[11px] whitespace-nowrap">
                                <div class="font-bold text-slate-900">{{ $ev->event_time->format('d M Y - H:i') }} UTC</div>
                                <div class="text-slate-500 font-medium">{{ $ev->event_time->diffForHumans() }}</div>
                            </td>

                            <!-- Actions -->
                            <td class="px-6 py-4 text-right whitespace-nowrap">
                                @if($ev->shipment)
                                    <a href="{{ route('shipments.show', $ev->shipment) }}" class="inline-flex items-center space-x-1 px-3 py-1.5 rounded-lg border border-slate-300 bg-white text-slate-700 hover:bg-slate-100 hover:text-slate-900 transition-colors font-semibold shadow-xs">
                                        <span>View Map</span>
                                        <svg class="w-3.5 h-3.5 text-ocean-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-slate-400">
                                <div class="flex flex-col items-center justify-center space-y-2">
                                    <svg class="w-10 h-10 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
                                    <span class="font-bold text-slate-700">No Tracking Events Found</span>
                                    <span class="text-xs text-slate-500">No milestone events matched your current search and filter criteria.</span>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($trackingEvents->hasPages())
            <div class="px-6 py-4 border-t border-slate-200 bg-slate-50/50">
                {{ $trackingEvents->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
