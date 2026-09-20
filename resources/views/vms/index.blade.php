@extends('layouts.app')

@section('title', 'Virtual Machines')

@push('styles')
    @vite('resources/css/vms.css')
@endpush

@section('breadcrumb')
    <span>Virtual Resources</span>
    <span class="breadcrumb-separator">/</span>
    <span>VMs</span>
@endsection

@section('topbar_title')
    Virtual Machines
@endsection

@section('topbar_subtitle')
    Manage virtual machine configurations and resources.
@endsection

@section('topbar_actions')
    <button
        type="button"
        class="topbar-action-primary"
        id="openAddVmModal"
    >
        + Add VM
    </button>
@endsection

@section('content')

<div class="vms-page">

    {{-- =========================================================
         SUCCESS MESSAGE
    ========================================================== --}}

 @if(session('success'))
    <div class="success-message" id="successMessage">
        {{ session('success') }}
    </div>

    <script>
        setTimeout(() => {
            const message = document.getElementById('successMessage');

            if (message) {
                message.style.transition = 'opacity 0.4s ease';
                message.style.opacity = '0';

                setTimeout(() => {
                    message.remove();
                }, 400);
            }
        }, 2500);
    </script>
@endif

    {{-- =========================================================
         VALIDATION ERROR SUMMARY
    ========================================================== --}}

    @if($errors->any())
        <div class="form-error-summary">
            <strong>Please correct the following errors:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- =========================================================
         MAIN VM CARD
         Same structural pattern as Interfaces page:
         TOOLBAR → STATS → TABLE → FOOTER
    ========================================================== --}}

    <div class="vm-main-card">

        {{-- TOOLBAR --}}
        <div class="vm-toolbar">

            <input
                type="text"
                id="vmSearch"
                class="search-input"
                placeholder="Search VMs..."
                autocomplete="off"
            >

            <select
                id="vmStatusFilter"
                class="filter-select"
            >
                <option value="">All Status</option>
                <option value="running">Running</option>
                <option value="stopped">Stopped</option>
                <option value="suspended">Suspended</option>
                <option value="disabled">Disabled</option>
            </select>

        </div>

        {{-- STAT CARDS --}}
        <div class="vm-stats">

            <div
                class="stat-card"
                data-status=""
                role="button"
                tabindex="0"
            >
                <div class="stat-label">TOTAL VMs</div>
                <div class="stat-value">{{ $totalVms }}</div>
            </div>

            <div
                class="stat-card"
                data-status="running"
                role="button"
                tabindex="0"
            >
                <div class="stat-label">RUNNING VMs</div>
                <div class="stat-value">{{ $runningVms }}</div>
            </div>

            <div
                class="stat-card"
                data-status="stopped"
                role="button"
                tabindex="0"
            >
                <div class="stat-label">STOPPED VMs</div>
                <div class="stat-value">{{ $stoppedVms }}</div>
            </div>

            <div
                class="stat-card"
                data-status="suspended"
                role="button"
                tabindex="0"
            >
                <div class="stat-label">SUSPENDED VMs</div>
                <div class="stat-value">{{ $suspendedVms }}</div>
            </div>

            <div
                class="stat-card"
                data-status="disabled"
                role="button"
                tabindex="0"
            >
                <div class="stat-label">DISABLED VMs</div>
                <div class="stat-value">{{ $disabledVms }}</div>
            </div>

        </div>

        {{-- TABLE --}}
        <div class="vm-table-wrapper">

            <table class="vm-table">
                <thead>
                    <tr>
                        <th>NAME</th>
                        <th>HOSTNAME</th>
                        <th>IP ADDRESS</th>
                        <th>OS</th>
                        <th>VCPU</th>
                        <th>MEMORY</th>
                        <th>STATUS</th>
                        <th>ACTIONS</th>
                    </tr>
                </thead>

                <tbody id="vmTableBody">
                    @forelse($vms as $vm)
                        <tr
                            data-status="{{ $vm->status }}"
                            data-search="{{ strtolower(
                                $vm->name . ' ' .
                                ($vm->hostname ?? '') . ' ' .
                                ($vm->ip_address ?? '') . ' ' .
                                ($vm->operating_system ?? '') . ' ' .
                                ($vm->status ?? '')
                            ) }}"
                        >

                            <td>
                                <div class="vm-name">{{ $vm->name }}</div>
                                @if($vm->description)
                                    <div class="vm-description">{{ $vm->description }}</div>
                                @endif
                            </td>

                            <td>
                                <span class="technical-value">{{ $vm->hostname ?? '-' }}</span>
                            </td>

                            <td>
                                <span class="technical-value">{{ $vm->ip_address ?? '-' }}</span>
                            </td>

                            <td>{{ $vm->operating_system ?? '-' }}</td>

                            <td>
                                <span class="technical-value">{{ $vm->vcpus ?? '-' }}</span>
                            </td>

                            <td>
                                <span class="technical-value">
                                    {{ $vm->memory_mb ? $vm->memory_mb . ' MB' : '-' }}
                                </span>
                            </td>

                            <td>
                                <span class="status-badge status-{{ $vm->status }}">
                                    {{ strtoupper($vm->status) }}
                                </span>
                            </td>

                            <td>
                                <div class="action-buttons">

                                    <button
                                        type="button"
                                        class="action-btn"
                                        data-action="view"
                                        data-id="{{ $vm->id }}"
                                        data-name="{{ $vm->name }}"
                                        data-hostname="{{ $vm->hostname }}"
                                        data-ip-address="{{ $vm->ip_address }}"
                                        data-operating-system="{{ $vm->operating_system }}"
                                        data-vcpus="{{ $vm->vcpus }}"
                                        data-memory-mb="{{ $vm->memory_mb }}"
                                        data-storage-gb="{{ $vm->storage_gb }}"
                                        data-status="{{ $vm->status }}"
                                        data-description="{{ $vm->description }}"
                                        data-notes="{{ $vm->notes }}"
                                    >
                                        View
                                    </button>

                                    <button
                                        type="button"
                                        class="action-btn action-edit"
                                        data-action="edit"
                                        data-id="{{ $vm->id }}"
                                        data-update-url="{{ route('vms.update', $vm) }}"
                                        data-name="{{ $vm->name }}"
                                        data-hostname="{{ $vm->hostname }}"
                                        data-ip-address="{{ $vm->ip_address }}"
                                        data-operating-system="{{ $vm->operating_system }}"
                                        data-vcpus="{{ $vm->vcpus }}"
                                        data-memory-mb="{{ $vm->memory_mb }}"
                                        data-storage-gb="{{ $vm->storage_gb }}"
                                        data-status="{{ $vm->status }}"
                                        data-description="{{ $vm->description }}"
                                        data-notes="{{ $vm->notes }}"
                                    >
                                        Edit
                                    </button>

                                    <form
    action="{{ route('vms.destroy', $vm) }}"
    method="POST"
    class="delete-vm-form"
>
    @csrf
    @method('DELETE')

    <button
        type="submit"
        class="action-btn action-delete"
        data-name="{{ $vm->name }}"
    >
        Delete
    </button>
</form>

                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr id="emptyVmRow">
                            <td colspan="8" class="empty-state">
                                No VMs found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>

        {{-- TABLE FOOTER --}}
        <div class="vm-table-footer">
            <span id="vmResultCount">
                Showing {{ $vms->count() }} VM(s)
            </span>
        </div>

    </div>

</div>

{{-- =============================================================
     ADD VM MODAL
============================================================= --}}

<dialog
    id="addVmModal"
    class="vm-modal"
>

    <div class="vm-modal-header">

        <div>

            <div class="breadcrumb">
                Virtual Resources / VMs
            </div>

            <h2>
                Add Virtual Machine
            </h2>

            <p>
                Create a new virtual machine configuration and resource allocation.
            </p>

        </div>


        <button
            type="button"
            class="modal-close"
            data-close-modal="addVmModal"
        >
            ×
        </button>

    </div>


    <form
        action="{{ route('vms.store') }}"
        method="POST"
        id="addVmForm"
    >

        @csrf


        {{-- CORE INFORMATION --}}

        <div class="form-section">

            <div class="form-section-title">
                CORE INFORMATION
            </div>


            <div class="form-grid">


                {{-- VM NAME --}}

                <div class="form-group">

                    <label for="add_name">
                        VM Name
                    </label>

                    <input
                        type="text"
                        id="add_name"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="e.g. VM-JAKARTA-01"
                        required
                    >

                </div>


                {{-- HOSTNAME --}}

                <div class="form-group">

                    <label for="add_hostname">
                        Hostname
                    </label>

                    <input
                        type="text"
                        id="add_hostname"
                        name="hostname"
                        value="{{ old('hostname') }}"
                        placeholder="e.g. vm-jakarta-01"
                    >

                </div>


                {{-- IP ADDRESS --}}

                <div class="form-group">

                    <label for="add_ip_address">
                        IP Address
                    </label>

                    <input
                        type="text"
                        id="add_ip_address"
                        name="ip_address"
                        value="{{ old('ip_address') }}"
                        placeholder="e.g. 192.168.10.10"
                    >

                </div>


                {{-- OPERATING SYSTEM --}}

                <div class="form-group">

                    <label for="add_operating_system">
                        Operating System
                    </label>

                    <input
                        type="text"
                        id="add_operating_system"
                        name="operating_system"
                        value="{{ old('operating_system') }}"
                        placeholder="e.g. Ubuntu 24.04"
                    >

                </div>


                {{-- STATUS --}}

                <div class="form-group">

                    <label for="add_status">
                        Status
                    </label>

                    <select
                        id="add_status"
                        name="status"
                        required
                    >

                        <option
                            value="running"
                            {{ old('status', 'running') === 'running' ? 'selected' : '' }}
                        >
                            Running
                        </option>

                        <option
                            value="stopped"
                            {{ old('status') === 'stopped' ? 'selected' : '' }}
                        >
                            Stopped
                        </option>

                        <option
                            value="suspended"
                            {{ old('status') === 'suspended' ? 'selected' : '' }}
                        >
                            Suspended
                        </option>

                        <option
                            value="disabled"
                            {{ old('status') === 'disabled' ? 'selected' : '' }}
                        >
                            Disabled
                        </option>

                    </select>

                </div>

            </div>

        </div>


        {{-- RESOURCE INFORMATION --}}

        <div class="form-section">

            <div class="form-section-title">
                RESOURCE INFORMATION
            </div>


            <div class="form-grid">


                {{-- VCPU --}}

                <div class="form-group">

                    <label for="add_vcpus">
                        vCPU
                    </label>

                    <input
                        type="number"
                        id="add_vcpus"
                        name="vcpus"
                        value="{{ old('vcpus') }}"
                        min="1"
                        placeholder="e.g. 4"
                    >

                </div>


                {{-- MEMORY --}}

                <div class="form-group">

                    <label for="add_memory_mb">
                        Memory (MB)
                    </label>

                    <input
                        type="number"
                        id="add_memory_mb"
                        name="memory_mb"
                        value="{{ old('memory_mb') }}"
                        min="1"
                        placeholder="e.g. 8192"
                    >

                </div>


                {{-- STORAGE --}}

                <div class="form-group">

                    <label for="add_storage_gb">
                        Storage (GB)
                    </label>

                    <input
                        type="number"
                        id="add_storage_gb"
                        name="storage_gb"
                        value="{{ old('storage_gb') }}"
                        min="1"
                        placeholder="e.g. 50"
                    >

                </div>

            </div>

        </div>


        {{-- DESCRIPTION --}}

        <div class="form-section">

            <div class="form-section-title">
                DESCRIPTION
            </div>

            <div class="form-group">

                <label for="add_description">
                    Description
                </label>

                <textarea
                    id="add_description"
                    name="description"
                    rows="4"
                    placeholder="Describe this virtual machine..."
                >{{ old('description') }}</textarea>

            </div>

        </div>


        {{-- NOTES --}}

        <div class="form-section">

            <div class="form-section-title">
                NOTES
            </div>

            <div class="form-group">

                <label for="add_notes">
                    Notes
                </label>

                <textarea
                    id="add_notes"
                    name="notes"
                    rows="4"
                    placeholder="Additional notes..."
                >{{ old('notes') }}</textarea>

            </div>

        </div>


        {{-- FOOTER --}}

        <div class="form-footer">

            <button
                type="button"
                class="action-btn"
                data-close-modal="addVmModal"
            >
                Cancel
            </button>

            <button
                type="submit"
                class="primary-btn"
            >
                Create VM
            </button>

        </div>

    </form>

</dialog>



{{-- =============================================================
     VIEW VM MODAL
============================================================= --}}

<dialog
    id="viewVmModal"
    class="vm-modal"
>

    <div class="vm-modal-header">

        <div>

            <div class="breadcrumb">
                Virtual Resources / VMs / View
            </div>

            <h2>
                Virtual Machine Details
            </h2>

            <p>
                Virtual machine configuration and resource details.
            </p>

        </div>


        <button
            type="button"
            class="modal-close"
            data-close-modal="viewVmModal"
        >
            ×
        </button>

    </div>


    {{-- CORE INFORMATION --}}

    <div class="detail-section">

        <div class="detail-section-title">
            CORE INFORMATION
        </div>


        <div class="detail-grid">

            <div class="detail-item">

                <div class="detail-label">
                    VM Name
                </div>

                <div
                    class="detail-value"
                    id="view_vm_name"
                >
                    -
                </div>

            </div>


            <div class="detail-item">

                <div class="detail-label">
                    Hostname
                </div>

                <div
                    class="detail-value technical-value"
                    id="view_vm_hostname"
                >
                    -
                </div>

            </div>


            <div class="detail-item">

                <div class="detail-label">
                    Status
                </div>

                <div
                    class="detail-value"
                    id="view_vm_status"
                >
                    -
                </div>

            </div>


            <div class="detail-item">

                <div class="detail-label">
                    Operating System
                </div>

                <div
                    class="detail-value"
                    id="view_vm_operating_system"
                >
                    -
                </div>

            </div>

        </div>

    </div>


    {{-- RESOURCE INFORMATION --}}

    <div class="detail-section">

        <div class="detail-section-title">
            RESOURCE INFORMATION
        </div>


        <div class="detail-grid">

            <div class="detail-item">

                <div class="detail-label">
                    IP Address
                </div>

                <div
                    class="detail-value technical-value"
                    id="view_vm_ip_address"
                >
                    -
                </div>

            </div>


            <div class="detail-item">

                <div class="detail-label">
                    vCPU
                </div>

                <div
                    class="detail-value technical-value"
                    id="view_vm_vcpus"
                >
                    -
                </div>

            </div>


            <div class="detail-item">

                <div class="detail-label">
                    Memory
                </div>

                <div
                    class="detail-value technical-value"
                    id="view_vm_memory"
                >
                    -
                </div>

            </div>


            <div class="detail-item">

                <div class="detail-label">
                    Storage
                </div>

                <div
                    class="detail-value technical-value"
                    id="view_vm_storage"
                >
                    -
                </div>

            </div>

        </div>

    </div>


    {{-- DESCRIPTION --}}

    <div class="detail-section">

        <div class="detail-section-title">
            DESCRIPTION
        </div>

        <div
            class="detail-text"
            id="view_vm_description"
        >
            -
        </div>

    </div>


    {{-- NOTES --}}

    <div class="detail-section">

        <div class="detail-section-title">
            NOTES
        </div>

        <div
            class="detail-text"
            id="view_vm_notes"
        >
            -
        </div>

    </div>


    {{-- FOOTER --}}

    <div class="detail-footer">

        <button
            type="button"
            class="action-btn"
            data-close-modal="viewVmModal"
        >
            Close
        </button>

    </div>

</dialog>



{{-- =============================================================
     EDIT VM MODAL
============================================================= --}}

<dialog
    id="editVmModal"
    class="vm-modal"
>

    <div class="vm-modal-header">

        <div>

            <div class="breadcrumb">
                Virtual Resources / VMs / Edit
            </div>

            <h2>
                Edit Virtual Machine
            </h2>

            <p>
                Update virtual machine configuration and resource details.
            </p>

        </div>


        <button
            type="button"
            class="modal-close"
            data-close-modal="editVmModal"
        >
            ×
        </button>

    </div>


    <form
        method="POST"
        id="editVmForm"
    >

        @csrf

        @method('PUT')


        {{-- CORE INFORMATION --}}

        <div class="form-section">

            <div class="form-section-title">
                CORE INFORMATION
            </div>


            <div class="form-grid">


                {{-- VM NAME --}}

                <div class="form-group">

                    <label for="edit_name">
                        VM Name
                    </label>

                    <input
                        type="text"
                        id="edit_name"
                        name="name"
                        required
                    >

                </div>


                {{-- HOSTNAME --}}

                <div class="form-group">

                    <label for="edit_hostname">
                        Hostname
                    </label>

                    <input
                        type="text"
                        id="edit_hostname"
                        name="hostname"
                    >

                </div>


                {{-- IP ADDRESS --}}

                <div class="form-group">

                    <label for="edit_ip_address">
                        IP Address
                    </label>

                    <input
                        type="text"
                        id="edit_ip_address"
                        name="ip_address"
                        placeholder="e.g. 192.168.10.10"
                    >

                </div>


                {{-- OPERATING SYSTEM --}}

                <div class="form-group">

                    <label for="edit_operating_system">
                        Operating System
                    </label>

                    <input
                        type="text"
                        id="edit_operating_system"
                        name="operating_system"
                        placeholder="e.g. Ubuntu 24.04"
                    >

                </div>


                {{-- STATUS --}}

                <div class="form-group">

                    <label for="edit_status">
                        Status
                    </label>

                    <select
                        id="edit_status"
                        name="status"
                        required
                    >

                        <option value="running">
                            Running
                        </option>

                        <option value="stopped">
                            Stopped
                        </option>

                        <option value="suspended">
                            Suspended
                        </option>

                        <option value="disabled">
                            Disabled
                        </option>

                    </select>

                </div>

            </div>

        </div>


        {{-- RESOURCE INFORMATION --}}

        <div class="form-section">

            <div class="form-section-title">
                RESOURCE INFORMATION
            </div>


            <div class="form-grid">


                {{-- VCPU --}}

                <div class="form-group">

                    <label for="edit_vcpus">
                        vCPU
                    </label>

                    <input
                        type="number"
                        id="edit_vcpus"
                        name="vcpus"
                        min="1"
                    >

                </div>


                {{-- MEMORY --}}

                <div class="form-group">

                    <label for="edit_memory_mb">
                        Memory (MB)
                    </label>

                    <input
                        type="number"
                        id="edit_memory_mb"
                        name="memory_mb"
                        min="1"
                    >

                </div>


                {{-- STORAGE --}}

                <div class="form-group">

                    <label for="edit_storage_gb">
                        Storage (GB)
                    </label>

                    <input
                        type="number"
                        id="edit_storage_gb"
                        name="storage_gb"
                        min="1"
                    >

                </div>

            </div>

        </div>


        {{-- DESCRIPTION --}}

        <div class="form-section">

            <div class="form-section-title">
                DESCRIPTION
            </div>

            <div class="form-group">

                <label for="edit_description">
                    Description
                </label>

                <textarea
                    id="edit_description"
                    name="description"
                    rows="4"
                    placeholder="Describe this virtual machine..."
                ></textarea>

            </div>

        </div>


        {{-- NOTES --}}

        <div class="form-section">

            <div class="form-section-title">
                NOTES
            </div>

            <div class="form-group">

                <label for="edit_notes">
                    Notes
                </label>

                <textarea
                    id="edit_notes"
                    name="notes"
                    rows="4"
                    placeholder="Additional notes..."
                ></textarea>

            </div>

        </div>


        {{-- FOOTER --}}

        <div class="form-footer">

            <button
                type="button"
                class="action-btn"
                data-close-modal="editVmModal"
            >
                Cancel
            </button>

            <button
                type="submit"
                class="primary-btn"
            >
                Update VM
            </button>

        </div>

    </form>

</dialog>

{{-- =============================================================
     DELETE VM MODAL
============================================================= --}}

<dialog
    id="deleteVmModal"
    class="delete-vm-modal"
>

    <div class="delete-vm-card">

        {{-- HEADER --}}
        <div class="delete-vm-header">

            <div>
                <h2>Delete Virtual Machine</h2>

                <p>
                    Confirm that you want to permanently delete this virtual machine.
                </p>
            </div>

            <button
                type="button"
                class="delete-vm-close"
                data-close-modal="deleteVmModal"
                aria-label="Close"
            >
                ×
            </button>

        </div>


        {{-- BODY --}}
        <div class="delete-vm-body">

            <div class="delete-confirmation-box">

                <div class="delete-confirmation-title">
                    DELETE CONFIRMATION
                </div>

                <p class="delete-confirmation-text">
                    You are about to permanently delete:
                </p>

                <div
                    class="delete-vm-resource"
                    id="deleteVmName"
                >
                    -
                </div>

                <p class="delete-confirmation-warning">
                    This action cannot be undone. All configuration information
                    associated with this virtual machine will be removed.
                </p>

            </div>


            <div class="delete-vm-warning">
                <strong>Warning:</strong>
                Make sure this virtual machine is no longer required before
                continuing.
            </div>

        </div>


        {{-- FOOTER --}}
        <div class="delete-vm-footer">

            <button
                type="button"
                class="delete-vm-cancel"
                data-close-modal="deleteVmModal"
            >
                Cancel
            </button>


            <form
                id="deleteVmConfirmForm"
                method="POST"
                class="delete-vm-confirm-form"
            >
                @csrf
                @method('DELETE')

                <button
                    type="submit"
                    class="delete-vm-confirm-btn"
                >
                    Delete VM
                </button>
            </form>

        </div>

    </div>

</dialog>
@endsection


@push('scripts')

    @vite('resources/js/vms.js')

@endpush
