@extends('layouts.app')



@section('title', 'Equipment')



@push('styles')
    @vite(['resources/css/equipments.css'])
@endpush



@section('breadcrumb')

    <span>Physical Assets</span>

    <span class="breadcrumb-separator">/</span>

    <span>Equipment</span>

@endsection



@section('topbar_title')

    Equipment

@endsection



@section('topbar_subtitle')

    Manage physical equipment assets.

@endsection



@section('topbar_actions')

    @if(session('netasset_demo', false) || auth()->user()?->can('equipments.create'))
<button

        type="button"

        class="topbar-action-primary"

        id="openAddEquipmentModal"

    >

        + Add Equipment

    </button>
    @endif

@endsection



@section('content')



<div class="equipments-page">



    {{-- ================================================================

         PAGE HEADER

    ================================================================= --}}







    {{-- ================================================================

         EQUIPMENT LIST CARD

    ================================================================= --}}

    <div class="equipment-table-card equipment-list-card">



        {{-- TOOLBAR --}}

        <div class="equipment-toolbar">



            <div class="equipment-search-wrapper">



                <span class="equipment-search-icon">

                    ⌕

                </span>



                <input

                    type="text"

                    id="equipmentSearch"

                    class="equipment-search"

                    placeholder="Search equipment..."

                    autocomplete="off"

                >



            </div>



            <div class="equipment-filter-wrapper">



                <select

                    id="equipmentStatusFilter"

                    class="equipment-status-filter"

                >

                    <option value="all">

                        All Status

                    </option>



                    <option value="active">

                        Active

                    </option>



                    <option value="maintenance">

                        Maintenance

                    </option>



                    <option value="retired">

                        Retired

                    </option>

                </select>



            </div>



        </div>






    {{-- ================================================================

         STATISTICS

    ================================================================= --}}

 <div class="equipment-stats">



    {{-- TOTAL --}}

    <div

        class="equipment-stat-card active-card"

        data-status-filter="all"

        role="button"

        tabindex="0"

    >

        <div class="stat-label">

            TOTAL EQUIPMENTS

        </div>



        <div class="stat-value">

            {{ $totalEquipments }}

        </div>

    </div>





    {{-- ACTIVE --}}

    <div

        class="equipment-stat-card status-filter-card"

        data-status-filter="active"

        role="button"

        tabindex="0"

    >

        <div class="stat-label">

            ACTIVE

        </div>



        <div class="stat-value">

            {{ $activeEquipments }}

        </div>

    </div>





    {{-- MAINTENANCE --}}

    <div

        class="equipment-stat-card status-filter-card"

        data-status-filter="maintenance"

        role="button"

        tabindex="0"

    >

        <div class="stat-label">

            MAINTENANCE

        </div>



        <div class="stat-value">

            {{ $maintenanceEquipments }}

        </div>

    </div>





    {{-- RETIRED --}}

    <div

        class="equipment-stat-card status-filter-card"

        data-status-filter="retired"

        role="button"

        tabindex="0"

    >

        <div class="stat-label">

            RETIRED

        </div>



        <div class="stat-value">

            {{ $retiredEquipments }}

        </div>

    </div>



</div>



        {{-- TABLE --}}

        <div class="equipment-table-wrapper">



            <table class="equipment-table">



                <thead>



                    <tr>



                        <th>ASSET</th>



                        <th>HOSTNAME</th>



                        <th>VENDOR / MODEL</th>



                        <th>EQUIPMENT TYPE</th>



                        <th>MANAGEMENT IP</th>



                        <th>LOCATION</th>



                        <th>STATUS</th>



                        <th>OPERATIONAL</th>



                        <th>ACTIONS</th>



                    </tr>



                </thead>



                <tbody id="equipmentTableBody">



                    @forelse ($equipments as $equipment)



                        @php

                            $asset = $equipment->asset;



                            $status = strtolower(

                                $asset?->status ?? ''

                            );



                            $operationalStatus = strtolower(

                                $equipment->operational_status ?? ''

                            );



                            $locationName =

                                $asset?->location?->name ?? '-';



                            $providerName =

                                $asset?->provider?->name ?? '-';



                            $searchText = strtolower(

                                implode(' ', [

                                    $asset?->asset_code ?? '',

                                    $asset?->name ?? '',

                                    $asset?->serial_number ?? '',

                                    $equipment->hostname ?? '',

                                    $equipment->vendor ?? '',

                                    $equipment->model ?? '',

                                    $equipment->management_ip ?? '',

                                    $equipment->equipment_type ?? '',

                                    $locationName,

                                    $providerName,

                                ])

                            );

                        @endphp



                        <tr

                            class="equipment-row"

                            data-status="{{ $status }}"

                            data-search="{{ $searchText }}"

                        >



                            {{-- ASSET --}}

                            <td>



                                <div class="asset-main">

                                    {{ $asset?->asset_code ?? '-' }}

                                </div>



                                <div class="asset-sub">

                                    {{ $asset?->name ?? '-' }}

                                </div>



                                @if ($asset?->serial_number)

                                    <div class="asset-meta">

                                        {{ $asset->serial_number }}

                                    </div>

                                @endif



                            </td>





                            {{-- HOSTNAME --}}

                            <td>



                                <div class="hostname-value">

                                    {{ $equipment->hostname ?? '-' }}

                                </div>



                            </td>





                            {{-- VENDOR / MODEL --}}

                            <td>



                                <div class="vendor-value">

                                    {{ $equipment->vendor ?? '-' }}

                                </div>



                                <div class="model-value">

                                    {{ $equipment->model ?? '-' }}

                                </div>



                            </td>





                            {{-- EQUIPMENT TYPE --}}

                            <td>



                                <div class="equipment-type-value">

                                    {{ $equipment->equipment_type ?? '-' }}

                                </div>



                            </td>





                            {{-- MANAGEMENT IP --}}

                            <td>



                                <span class="technical-value">

                                    {{ $equipment->management_ip ?? '-' }}

                                </span>



                            </td>





                            {{-- LOCATION --}}

                            <td>



                                <div class="location-value">

                                    {{ $locationName }}

                                </div>



                            </td>





                            {{-- STATUS --}}

                            <td>



                                <span

                                    class="status-badge status-{{ $status }}"

                                >

                                    {{ ucfirst($status ?: '-') }}

                                </span>



                            </td>





                            {{-- OPERATIONAL --}}
{{-- OPERATIONAL --}}
<td>

    @if ($operationalStatus === 'up')

        <span class="operational-status operational-up">
            UP
        </span>

    @elseif ($operationalStatus === 'down')

        <span class="operational-status operational-down">
            DOWN
        </span>

    @elseif ($operationalStatus === 'maintenance')

        <span class="operational-status operational-maintenance">
            MAINTENANCE
        </span>

    @else

        <span class="operational-status operational-empty">
            -
        </span>

    @endif

</td>
                           





                            {{-- ACTIONS --}}

                            <td>

                                <div class="equipment-actions">



                                    {{-- VIEW --}}

                                    <button

                                        type="button"

                                        class="action-btn action-view"

                                        data-equipment-id="{{ $equipment->id }}"

                                        title="View Equipment"

                                    >

                                        View

                                    </button>



                                    {{-- EDIT --}}

                                    @if(session('netasset_demo', false) || auth()->user()?->can('equipments.edit'))
<button

                                        type="button"

                                        class="action-btn action-edit"

                                        data-equipment-id="{{ $equipment->id }}"

                                        title="Edit Equipment"

                                    >

                                        Edit

                                    </button>
                                    @endif



                                    {{-- DELETE --}}

                                    @if(session('netasset_demo', false) || auth()->user()?->can('equipments.delete'))
<form

                                        method="POST"

                                        action="{{ route('equipments.destroy', $equipment) }}"

                                        class="delete-equipment-form"

                                        data-equipment-name="{{ $asset?->name ?? 'this equipment' }}"

                                    >

                                        @csrf

                                        @method('DELETE')



                                        <button

                                            type="submit"

                                            class="action-btn action-delete"

                                            title="Delete Equipment"

                                        >

                                            Delete

                                        </button>

                                    </form>
                                    @endif



                                </div>

                            </td>



                        </tr>



                    @empty



                        <tr>

                            <td colspan="9">

                                <div class="equipment-empty-state">

                                    <div class="equipment-empty-title">

                                        No equipment assets found.

                                    </div>

                                    <div class="equipment-empty-text">

                                        Add your first equipment to get started.

                                    </div>

                                </div>

                            </td>

                        </tr>



                    @endforelse



                </tbody>



            </table>



            {{-- FOOTER --}}

            <div class="equipment-table-footer">



                <span id="equipmentFooterCount">

                    Showing {{ $totalEquipments }} equipment(s)

                </span>



            </div>



        </div>



    </div>



</div>

{{-- ================================================================
     ADD EQUIPMENT — MASTER FORM MODAL
================================================================= --}}
@if(session('netasset_demo', false) || auth()->user()?->can('equipments.create'))
<x-modals.form
    id="addEquipmentModal"
    eyebrow="PHYSICAL ASSET"
    title="Add Equipment"
    description="Create a new physical equipment asset."
    formId="addEquipmentForm"
    submitText="Create Equipment"
>
@csrf

<input type="hidden" name="_method" id="addEquipmentFormMethod" value="POST">





            {{-- =========================================================

                 CORE ASSET

            ========================================================== --}}

            <section class="equipment-form-section">



                <div class="equipment-form-section__title">

                    CORE ASSET

                </div>





                <div class="equipment-form-grid">



                    {{-- ASSET CODE --}}

                    <div class="netasset-form-modal__field">



                        <label for="asset_code">

                            Asset Code

                        </label>



                        <input class="netasset-form-modal__input"

                            type="text"

                            id="asset_code"

                            name="asset_code"

                            value="{{ old('asset_code') }}"

                            placeholder="e.g. EQ-JKT-001"

                            required

                        >



                    </div>





                    {{-- ASSET NAME --}}

                    <div class="netasset-form-modal__field">



                        <label for="asset_name">

                            Asset Name

                        </label>



                        <input class="netasset-form-modal__input"

                            type="text"

                            id="asset_name"

                            name="asset_name"

                            value="{{ old('asset_name') }}"

                            placeholder="e.g. Core Network Equipment"

                            required

                        >



                    </div>





                    {{-- SERIAL NUMBER --}}

                    <div class="netasset-form-modal__field">



                        <label for="serial_number">

                            Serial Number

                        </label>



                        <input class="netasset-form-modal__input"

                            type="text"

                            id="serial_number"

                            name="serial_number"

                            value="{{ old('serial_number') }}"

                            placeholder="Enter serial number"

                        >



                    </div>





                    {{-- LIFECYCLE STATUS --}}

                    <div class="netasset-form-modal__field">



                        <label for="status">

                            Lifecycle Status

                        </label>



                        <select class="netasset-form-modal__select"

                            id="status"

                            name="status"

                            required

                        >



                            <option value="active"

                                {{ old('status', 'active') === 'active' ? 'selected' : '' }}>

                                Active

                            </option>



                            <option value="maintenance"

                                {{ old('status') === 'maintenance' ? 'selected' : '' }}>

                                Maintenance

                            </option>



                            <option value="retired"

                                {{ old('status') === 'retired' ? 'selected' : '' }}>

                                Retired

                            </option>



                        </select>



                    </div>





                    {{-- LOCATION --}}

                    <div class="netasset-form-modal__field">



                        <label for="location_id">

                            Location

                        </label>



                        <select class="netasset-form-modal__select"

                            id="location_id"

                            name="location_id"

                        >



                            <option value="">

                                Select Location

                            </option>



                            @foreach ($locations as $location)



                                <option

                                    value="{{ $location->id }}"

                                    {{ old('location_id') == $location->id ? 'selected' : '' }}

                                >

                                    {{ $location->name }}

                                </option>



                            @endforeach



                        </select>



                    </div>





                    {{-- PROVIDER --}}

                    <div class="netasset-form-modal__field">



                        <label for="provider_id">

                            Provider

                        </label>



                        <select class="netasset-form-modal__select"

                            id="provider_id"

                            name="provider_id"

                        >



                            <option value="">

                                Select Provider

                            </option>



                            @foreach ($providers as $provider)



                                <option

                                    value="{{ $provider->id }}"

                                    {{ old('provider_id') == $provider->id ? 'selected' : '' }}

                                >

                                    {{ $provider->name }}

                                </option>



                            @endforeach



                        </select>



                    </div>



                </div>





                {{-- DESCRIPTION --}}

                <div class="netasset-form-modal__field netasset-form-modal__field--full">



                    <label for="description">

                        Description

                    </label>



                    <textarea class="netasset-form-modal__textarea"

                        id="description"

                        name="description"

                        rows="3"

                        placeholder="Enter asset description..."

                    >{{ old('description') }}</textarea>



                </div>



            </section>





            {{-- =========================================================

                 EQUIPMENT INFORMATION

            ========================================================== --}}

            <section class="equipment-form-section">



                <div class="equipment-form-section__title">

                    EQUIPMENT INFORMATION

                </div>





                <div class="equipment-form-grid">



                    {{-- HOSTNAME --}}

                    <div class="netasset-form-modal__field">



                        <label for="hostname">

                            Hostname

                        </label>



                        <input class="netasset-form-modal__input"

                            type="text"

                            id="hostname"

                            name="hostname"

                            value="{{ old('hostname') }}"

                            placeholder="e.g. eq-jkt-core-01"

                        >



                    </div>





                    {{-- VENDOR --}}

                    <div class="netasset-form-modal__field">



                        <label for="vendor">

                            Vendor

                        </label>



                        <input class="netasset-form-modal__input"

                            type="text"

                            id="vendor"

                            name="vendor"

                            value="{{ old('vendor') }}"

                            placeholder="e.g. Cisco"

                        >



                    </div>





                    {{-- MODEL --}}

                    <div class="netasset-form-modal__field">



                        <label for="model">

                            Model

                        </label>



                        <input class="netasset-form-modal__input"

                            type="text"

                            id="model"

                            name="model"

                            value="{{ old('model') }}"

                            placeholder="e.g. Catalyst 9300"

                        >



                    </div>





                    {{-- PART NUMBER --}}

                    <div class="netasset-form-modal__field">



                        <label for="part_number">

                            Part Number

                        </label>



                        <input class="netasset-form-modal__input"

                            type="text"

                            id="part_number"

                            name="part_number"

                            value="{{ old('part_number') }}"

                            placeholder="Enter part number"

                        >



                    </div>





                    {{-- MANAGEMENT IP --}}

                    <div class="netasset-form-modal__field">



                        <label for="management_ip">

                            Management IP

                        </label>



                        <input class="netasset-form-modal__input"

                            type="text"

                            id="management_ip"

                            name="management_ip"

                            value="{{ old('management_ip') }}"

                            placeholder="e.g. 10.0.0.10"

                        >



                    </div>





                    {{-- MAC ADDRESS --}}

                    <div class="netasset-form-modal__field">



                        <label for="mac_address">

                            MAC Address

                        </label>



                        <input class="netasset-form-modal__input"

                            type="text"

                            id="mac_address"

                            name="mac_address"

                            value="{{ old('mac_address') }}"

                            placeholder="e.g. 00:11:22:33:44:55"

                        >



                    </div>





                    {{-- EQUIPMENT TYPE --}}

                    <div class="netasset-form-modal__field">



                        <label for="equipment_type">

                            Equipment Type

                        </label>



                        <input class="netasset-form-modal__input"

                            type="text"

                            id="equipment_type"

                            name="equipment_type"

                            value="{{ old('equipment_type') }}"

                            placeholder="e.g. Firewall"

                        >



                    </div>



                </div>



            </section>





            {{-- =========================================================

                 PHYSICAL LOCATION

            ========================================================== --}}

            <section class="equipment-form-section">



                <div class="equipment-form-section__title">

                    PHYSICAL LOCATION

                </div>





                <div class="equipment-form-grid">



                    {{-- RACK --}}

                    <div class="netasset-form-modal__field">



                        <label for="rack">

                            Rack

                        </label>



                        <input class="netasset-form-modal__input"

                            type="text"

                            id="rack"

                            name="rack"

                            value="{{ old('rack') }}"

                            placeholder="e.g. RACK-JKT-01"

                        >



                    </div>





                    {{-- RACK U --}}

                    <div class="netasset-form-modal__field">



                        <label for="rack_u">

                            Rack U

                        </label>



                        <input class="netasset-form-modal__input"

                            type="text"

                            id="rack_u"

                            name="rack_u"

                            value="{{ old('rack_u') }}"

                            placeholder="e.g. 24"

                        >



                    </div>





                    {{-- OPERATIONAL STATUS --}}

                    <div class="netasset-form-modal__field">



                        <label for="operational_status">

                            Operational Status

                        </label>



                        <select class="netasset-form-modal__select"

                            id="operational_status"

                            name="operational_status"

                        >



                            <option value="">

                                Select Status

                            </option>



                            <option value="up"

                                {{ old('operational_status') === 'up' ? 'selected' : '' }}>

                                Up

                            </option>



                            <option value="down"

                                {{ old('operational_status') === 'down' ? 'selected' : '' }}>

                                Down

                            </option>



                            <option value="maintenance"

                                {{ old('operational_status') === 'maintenance' ? 'selected' : '' }}>

                                Maintenance

                            </option>



                        </select>



                    </div>



                </div>



            </section>





            {{-- =========================================================

                 NOTES

            ========================================================== --}}

            <section class="equipment-form-section">



                <div class="equipment-form-section__title">

                    NOTES

                </div>





                <div class="netasset-form-modal__field netasset-form-modal__field--full">



                    <label for="notes">

                        Notes

                    </label>



                    <textarea class="netasset-form-modal__textarea"

                        id="notes"

                        name="notes"

                        rows="4"

                        placeholder="Add additional notes..."

                    >{{ old('notes') }}</textarea>



                </div>



            </section>
</x-modals.form>
@endif

{{-- ================================================================
     VIEW EQUIPMENT — MASTER VIEW MODAL
================================================================= --}}
<x-modals.view
    id="viewEquipmentModal"
    eyebrow="PHYSICAL ASSET"
    title="Equipment Details"
    description="View physical equipment asset information."
>
    <div class="equipment-view-loading">
        Loading equipment information...
    </div>
</x-modals.view>

{{-- ================================================================
     EDIT EQUIPMENT — MASTER FORM MODAL
================================================================= --}}
@if(session('netasset_demo', false) || auth()->user()?->can('equipments.edit'))
<x-modals.form
    id="editEquipmentModal"
    eyebrow="PHYSICAL ASSET"
    title="Edit Equipment"
    description="Update equipment asset information."
    formId="editEquipmentForm"
    submitText="Save Changes"
>
@csrf

            <input type="hidden" name="_method" id="editEquipmentFormMethod" value="PUT">





            {{-- =========================================================

                 CORE ASSET

            ========================================================== --}}

            <section class="equipment-form-section">



                <div class="equipment-form-section__title">

                    CORE ASSET

                </div>



                <div class="equipment-form-grid">



                    <div class="netasset-form-modal__field">



                        <label for="edit_asset_code">

                            Asset Code

                        </label>



                        <input class="netasset-form-modal__input"

                            type="text"

                            id="edit_asset_code"

                            name="asset_code"

                            required

                        >



                    </div>





                    <div class="netasset-form-modal__field">



                        <label for="edit_asset_name">

                            Asset Name

                        </label>



                        <input class="netasset-form-modal__input"

                            type="text"

                            id="edit_asset_name"

                            name="asset_name"

                            required

                        >



                    </div>





                    <div class="netasset-form-modal__field">



                        <label for="edit_serial_number">

                            Serial Number

                        </label>



                        <input class="netasset-form-modal__input"

                            type="text"

                            id="edit_serial_number"

                            name="serial_number"

                        >



                    </div>





                    <div class="netasset-form-modal__field">



                        <label for="edit_status">

                            Lifecycle Status

                        </label>



                        <select class="netasset-form-modal__select"

                            id="edit_status"

                            name="status"

                            required

                        >

                            <option value="active">

                                Active

                            </option>



                            <option value="maintenance">

                                Maintenance

                            </option>



                            <option value="retired">

                                Retired

                            </option>

                        </select>



                    </div>





                    <div class="netasset-form-modal__field">



                        <label for="edit_location_id">

                            Location

                        </label>



                        <select class="netasset-form-modal__select"

                            id="edit_location_id"

                            name="location_id"

                        >



                            <option value="">

                                Select Location

                            </option>



                            @foreach ($locations as $location)



                                <option value="{{ $location->id }}">

                                    {{ $location->name }}

                                </option>



                            @endforeach



                        </select>



                    </div>





                    <div class="netasset-form-modal__field">



                        <label for="edit_provider_id">

                            Provider

                        </label>



                        <select class="netasset-form-modal__select"

                            id="edit_provider_id"

                            name="provider_id"

                        >



                            <option value="">

                                Select Provider

                            </option>



                            @foreach ($providers as $provider)



                                <option value="{{ $provider->id }}">

                                    {{ $provider->name }}

                                </option>



                            @endforeach



                        </select>



                    </div>



                </div>





                <div class="netasset-form-modal__field netasset-form-modal__field--full">



                    <label for="edit_description">

                        Description

                    </label>



                    <textarea class="netasset-form-modal__textarea"

                        id="edit_description"

                        name="description"

                        rows="3"

                    ></textarea>



                </div>



            </section>





            {{-- =========================================================

                 EQUIPMENT INFORMATION

            ========================================================== --}}

            <section class="equipment-form-section">



                <div class="equipment-form-section__title">

                    EQUIPMENT INFORMATION

                </div>



                <div class="equipment-form-grid">



                    <div class="netasset-form-modal__field">



                        <label for="edit_hostname">

                            Hostname

                        </label>



                        <input class="netasset-form-modal__input"

                            type="text"

                            id="edit_hostname"

                            name="hostname"

                        >



                    </div>





                    <div class="netasset-form-modal__field">



                        <label for="edit_vendor">

                            Vendor

                        </label>



                        <input class="netasset-form-modal__input"

                            type="text"

                            id="edit_vendor"

                            name="vendor"

                        >



                    </div>





                    <div class="netasset-form-modal__field">



                        <label for="edit_model">

                            Model

                        </label>



                        <input class="netasset-form-modal__input"

                            type="text"

                            id="edit_model"

                            name="model"

                        >



                    </div>





                    <div class="netasset-form-modal__field">



                        <label for="edit_part_number">

                            Part Number

                        </label>



                        <input class="netasset-form-modal__input"

                            type="text"

                            id="edit_part_number"

                            name="part_number"

                        >



                    </div>





                    <div class="netasset-form-modal__field">



                        <label for="edit_management_ip">

                            Management IP

                        </label>



                        <input class="netasset-form-modal__input"

                            type="text"

                            id="edit_management_ip"

                            name="management_ip"

                        >



                    </div>





                    <div class="netasset-form-modal__field">



                        <label for="edit_mac_address">

                            MAC Address

                        </label>



                        <input class="netasset-form-modal__input"

                            type="text"

                            id="edit_mac_address"

                            name="mac_address"

                        >



                    </div>





                    <div class="netasset-form-modal__field">



                        <label for="edit_equipment_type">

                            Equipment Type

                        </label>



                        <input class="netasset-form-modal__input"

                            type="text"

                            id="edit_equipment_type"

                            name="equipment_type"

                        >



                    </div>



                </div>



            </section>





            {{-- =========================================================

                 PHYSICAL LOCATION

            ========================================================== --}}

            <section class="equipment-form-section">



                <div class="equipment-form-section__title">

                    PHYSICAL LOCATION

                </div>



                <div class="equipment-form-grid">



                    <div class="netasset-form-modal__field">



                        <label for="edit_rack">

                            Rack

                        </label>



                        <input class="netasset-form-modal__input"

                            type="text"

                            id="edit_rack"

                            name="rack"

                        >



                    </div>





                    <div class="netasset-form-modal__field">



                        <label for="edit_rack_u">

                            Rack U

                        </label>



                        <input class="netasset-form-modal__input"

                            type="text"

                            id="edit_rack_u"

                            name="rack_u"

                        >



                    </div>





                    <div class="netasset-form-modal__field">



                        <label for="edit_operational_status">

                            Operational Status

                        </label>



                        <select class="netasset-form-modal__select"

                            id="edit_operational_status"

                            name="operational_status"

                        >



                            <option value="">

                                Select Status

                            </option>



                            <option value="up">

                                Up

                            </option>



                            <option value="down">

                                Down

                            </option>



                            <option value="maintenance">

                                Maintenance

                            </option>



                        </select>



                    </div>



                </div>



            </section>
</x-modals.form>
@endif

{{-- ================================================================
     DELETE EQUIPMENT — MASTER DELETE MODAL
================================================================= --}}
@if(session('netasset_demo', false) || auth()->user()?->can('equipments.delete'))
<x-modals.delete
    id="deleteEquipmentModal"
    title="Delete Equipment"
    description="This action cannot be undone."
    target="Equipment"
    targetLabel="Equipment"
    confirmText="Delete Equipment"
    formId="deleteEquipmentForm"
    formMethod="DELETE"
/>
@endif

{{-- ================================================================

     VALIDATION ERRORS

================================================================= --}}

@if ($errors->any())



    <dialog

        open

        class="equipment-error-modal"

    >



        <div class="equipment-error-content">



            <div class="equipment-error-header">



                <h2>

                    Please check the form

                </h2>



                <button

                    type="button"

                    onclick="this.closest('dialog').close()"

                    class="modal-close-btn"

                >

                    ×

                </button>



            </div>



            <div class="equipment-error-list">



                @foreach ($errors->all() as $error)



                    <div>

                        {{ $error }}

                    </div>



                @endforeach



            </div>



        </div>



    </dialog>



@endif

@push('scripts')
    @vite('resources/js/equipments.js')
@endpush

@endsection
