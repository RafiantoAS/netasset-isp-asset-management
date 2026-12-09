@extends('layouts.app')



@section('title', 'Virtual Machines')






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

    @can('vms.create')
    <button

        type="button"

        class="topbar-action-primary"

        id="openAddVmModal"

    >

        + Add VM

    </button>
    @endcan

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



                                    @can('vms.edit')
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
                                    @endcan



                                    @can('vms.delete')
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
                                    @endcan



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

\============================================================= --}}



@can('vms.create')
<dialog id="addVmModal" class="netasset-form-modal" aria-labelledby="addVmModalTitle">
    <div class="netasset-form-modal__content">
        <header class="netasset-form-modal__header">
            <div>
                <p class="netasset-form-modal__eyebrow">Virtual Resources / VMs</p>
                <h2 class="netasset-form-modal__title" id="addVmModalTitle">Add Virtual Machine</h2>
                <p class="netasset-form-modal__description">Create a new virtual machine configuration and resource allocation.</p>
            </div>
            <button type="button" class="netasset-modal__close" data-close-modal="addVmModal" aria-label="Close">×</button>
        </header>
        <div class="netasset-form-modal__body">
            <form action="{{ route('vms.store') }}" method="POST" id="addVmForm">
@csrf





        {{-- CORE INFORMATION --}}



        <div class="vm-form-section">



            <div class="vm-form-section-title">

                CORE INFORMATION

            </div>





            <div class="netasset-form-modal__grid">





                {{-- VM NAME --}}



                <div class="netasset-form-modal__field">



                    <label class="netasset-form-modal__label" for="add_name">

                        VM Name

                    </label>



                    <input class="netasset-form-modal__input"

                        type="text"

                        id="add_name"

                        name="name"

                        value="{{ old('name') }}"

                        placeholder="e.g. VM-JAKARTA-01"

                        required

                    >



                </div>





                {{-- HOSTNAME --}}



                <div class="netasset-form-modal__field">



                    <label class="netasset-form-modal__label" for="add_hostname">

                        Hostname

                    </label>



                    <input class="netasset-form-modal__input"

                        type="text"

                        id="add_hostname"

                        name="hostname"

                        value="{{ old('hostname') }}"

                        placeholder="e.g. vm-jakarta-01"

                    >



                </div>





                {{-- IP ADDRESS --}}



                <div class="netasset-form-modal__field">



                    <label class="netasset-form-modal__label" for="add_ip_address">

                        IP Address

                    </label>



                    <input class="netasset-form-modal__input"

                        type="text"

                        id="add_ip_address"

                        name="ip_address"

                        value="{{ old('ip_address') }}"

                        placeholder="e.g. 192.168.10.10"

                    >



                </div>





                {{-- OPERATING SYSTEM --}}



                <div class="netasset-form-modal__field">



                    <label class="netasset-form-modal__label" for="add_operating_system">

                        Operating System

                    </label>



                    <input class="netasset-form-modal__input"

                        type="text"

                        id="add_operating_system"

                        name="operating_system"

                        value="{{ old('operating_system') }}"

                        placeholder="e.g. Ubuntu 24.04"

                    >



                </div>





                {{-- STATUS --}}



                <div class="netasset-form-modal__field">



                    <label class="netasset-form-modal__label" for="add_status">

                        Status

                    </label>



                    <select class="netasset-form-modal__select"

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



        <div class="vm-form-section">



            <div class="vm-form-section-title">

                RESOURCE INFORMATION

            </div>





            <div class="netasset-form-modal__grid">





                {{-- VCPU --}}



                <div class="netasset-form-modal__field">



                    <label class="netasset-form-modal__label" for="add_vcpus">

                        vCPU

                    </label>



                    <input class="netasset-form-modal__input"

                        type="number"

                        id="add_vcpus"

                        name="vcpus"

                        value="{{ old('vcpus') }}"

                        min="1"

                        placeholder="e.g. 4"

                    >



                </div>





                {{-- MEMORY --}}



                <div class="netasset-form-modal__field">



                    <label class="netasset-form-modal__label" for="add_memory_mb">

                        Memory (MB)

                    </label>



                    <input class="netasset-form-modal__input"

                        type="number"

                        id="add_memory_mb"

                        name="memory_mb"

                        value="{{ old('memory_mb') }}"

                        min="1"

                        placeholder="e.g. 8192"

                    >



                </div>





                {{-- STORAGE --}}



                <div class="netasset-form-modal__field">



                    <label class="netasset-form-modal__label" for="add_storage_gb">

                        Storage (GB)

                    </label>



                    <input class="netasset-form-modal__input"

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



        <div class="vm-form-section">



            <div class="vm-form-section-title">

                DESCRIPTION

            </div>



            <div class="netasset-form-modal__field">



                <label class="netasset-form-modal__label" for="add_description">

                    Description

                </label>



                <textarea class="netasset-form-modal__textarea"

                    id="add_description"

                    name="description"

                    rows="3"

                    placeholder="Describe this virtual machine..."

                >{{ old('description') }}</textarea>



            </div>



        </div>





        {{-- NOTES --}}



        <div class="vm-form-section">



            <div class="vm-form-section-title">

                NOTES

            </div>



            <div class="netasset-form-modal__field">



                <label class="netasset-form-modal__label" for="add_notes">

                    Notes

                </label>



                <textarea class="netasset-form-modal__textarea"

                    id="add_notes"

                    name="notes"

                    rows="3"

                    placeholder="Additional notes..."

                >{{ old('notes') }}</textarea>



            </div>



        </div>





        {{-- FOOTER --}}
            </form>
        </div>
        <footer class="netasset-form-modal__footer">
            <button type="button" class="netasset-modal__secondary-btn" data-close-modal="addVmModal">Cancel</button>
            <button type="submit" form="addVmForm" class="netasset-modal__primary-btn">Create VM</button>
        </footer>
    </div>
</dialog>
@endcan







{{-- =============================================================

     VIEW VM MODAL

\============================================================= --}}



<dialog id="viewVmModal" class="netasset-view-modal" aria-labelledby="viewVmModalTitle">
    <div class="netasset-view-modal__content">
        <header class="netasset-view-modal__header">
            <div>
                <p class="netasset-form-modal__eyebrow">Virtual Resources / VMs / View</p>
                <h2 class="netasset-view-modal__title" id="viewVmModalTitle">Virtual Machine Details</h2>
                <p class="netasset-view-modal__description">Virtual machine configuration and resource details.</p>
            </div>
            <button type="button" class="netasset-modal__close" data-close-modal="viewVmModal" aria-label="Close">×</button>
        </header>
        <div class="netasset-view-modal__body">
{{-- CORE INFORMATION --}}



    <div class="vm-detail-section">



        <div class="vm-detail-section-title">

            CORE INFORMATION

        </div>





        <div class="netasset-view-modal__detail-grid">



            <div class="vm-detail-item">



                <div class="vm-detail-label">

                    VM Name

                </div>



                <div

                    class="vm-detail-value"

                    id="view_vm_name"

                >

                    -

                </div>



            </div>





            <div class="vm-detail-item">



                <div class="vm-detail-label">

                    Hostname

                </div>



                <div

                    class="vm-detail-value technical-value"

                    id="view_vm_hostname"

                >

                    -

                </div>



            </div>





            <div class="vm-detail-item">



                <div class="vm-detail-label">

                    Status

                </div>



                <div

                    class="vm-detail-value"

                    id="view_vm_status"

                >

                    -

                </div>



            </div>





            <div class="vm-detail-item">



                <div class="vm-detail-label">

                    Operating System

                </div>



                <div

                    class="vm-detail-value"

                    id="view_vm_operating_system"

                >

                    -

                </div>



            </div>



        </div>



    </div>





    {{-- RESOURCE INFORMATION --}}



    <div class="vm-detail-section">



        <div class="vm-detail-section-title">

            RESOURCE INFORMATION

        </div>





        <div class="netasset-view-modal__detail-grid">



            <div class="vm-detail-item">



                <div class="vm-detail-label">

                    IP Address

                </div>



                <div

                    class="vm-detail-value technical-value"

                    id="view_vm_ip_address"

                >

                    -

                </div>



            </div>





            <div class="vm-detail-item">



                <div class="vm-detail-label">

                    vCPU

                </div>



                <div

                    class="vm-detail-value technical-value"

                    id="view_vm_vcpus"

                >

                    -

                </div>



            </div>





            <div class="vm-detail-item">



                <div class="vm-detail-label">

                    Memory

                </div>



                <div

                    class="vm-detail-value technical-value"

                    id="view_vm_memory"

                >

                    -

                </div>



            </div>





            <div class="vm-detail-item">



                <div class="vm-detail-label">

                    Storage

                </div>



                <div

                    class="vm-detail-value technical-value"

                    id="view_vm_storage"

                >

                    -

                </div>



            </div>



        </div>



    </div>





    {{-- DESCRIPTION --}}



    <div class="vm-detail-section">



        <div class="vm-detail-section-title">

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



    <div class="vm-detail-section">



        <div class="vm-detail-section-title">

            NOTES

        </div>



        <div

            class="detail-text"

            id="view_vm_notes"

        >

            -

        </div>



    </div>
        </div>
        <footer class="netasset-view-modal__footer">
            <button type="button" class="netasset-modal__secondary-btn" data-close-modal="viewVmModal">Close</button>
        </footer>
    </div>
</dialog>







{{-- =============================================================

     EDIT VM MODAL

\============================================================= --}}



@can('vms.edit')
<dialog id="editVmModal" class="netasset-form-modal" aria-labelledby="editVmModalTitle">
    <div class="netasset-form-modal__content">
        <header class="netasset-form-modal__header">
            <div>
                <p class="netasset-form-modal__eyebrow">Virtual Resources / VMs / Edit</p>
                <h2 class="netasset-form-modal__title" id="editVmModalTitle">Edit Virtual Machine</h2>
                <p class="netasset-form-modal__description">Update virtual machine configuration and resource details.</p>
            </div>
            <button type="button" class="netasset-modal__close" data-close-modal="editVmModal" aria-label="Close">×</button>
        </header>
        <div class="netasset-form-modal__body">
            <form method="POST" id="editVmForm">
@csrf



        @method('PUT')





        {{-- CORE INFORMATION --}}



        <div class="vm-form-section">



            <div class="vm-form-section-title">

                CORE INFORMATION

            </div>





            <div class="netasset-form-modal__grid">





                {{-- VM NAME --}}



                <div class="netasset-form-modal__field">



                    <label class="netasset-form-modal__label" for="edit_name">

                        VM Name

                    </label>



                    <input class="netasset-form-modal__input"

                        type="text"

                        id="edit_name"

                        name="name"

                        required

                    >



                </div>





                {{-- HOSTNAME --}}



                <div class="netasset-form-modal__field">



                    <label class="netasset-form-modal__label" for="edit_hostname">

                        Hostname

                    </label>



                    <input class="netasset-form-modal__input"

                        type="text"

                        id="edit_hostname"

                        name="hostname"

                    >



                </div>





                {{-- IP ADDRESS --}}



                <div class="netasset-form-modal__field">



                    <label class="netasset-form-modal__label" for="edit_ip_address">

                        IP Address

                    </label>



                    <input class="netasset-form-modal__input"

                        type="text"

                        id="edit_ip_address"

                        name="ip_address"

                        placeholder="e.g. 192.168.10.10"

                    >



                </div>





                {{-- OPERATING SYSTEM --}}



                <div class="netasset-form-modal__field">



                    <label class="netasset-form-modal__label" for="edit_operating_system">

                        Operating System

                    </label>



                    <input class="netasset-form-modal__input"

                        type="text"

                        id="edit_operating_system"

                        name="operating_system"

                        placeholder="e.g. Ubuntu 24.04"

                    >



                </div>





                {{-- STATUS --}}



                <div class="netasset-form-modal__field">



                    <label class="netasset-form-modal__label" for="edit_status">

                        Status

                    </label>



                    <select class="netasset-form-modal__select"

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



        <div class="vm-form-section">



            <div class="vm-form-section-title">

                RESOURCE INFORMATION

            </div>





            <div class="netasset-form-modal__grid">





                {{-- VCPU --}}



                <div class="netasset-form-modal__field">



                    <label class="netasset-form-modal__label" for="edit_vcpus">

                        vCPU

                    </label>



                    <input class="netasset-form-modal__input"

                        type="number"

                        id="edit_vcpus"

                        name="vcpus"

                        min="1"

                    >



                </div>





                {{-- MEMORY --}}



                <div class="netasset-form-modal__field">



                    <label class="netasset-form-modal__label" for="edit_memory_mb">

                        Memory (MB)

                    </label>



                    <input class="netasset-form-modal__input"

                        type="number"

                        id="edit_memory_mb"

                        name="memory_mb"

                        min="1"

                    >



                </div>





                {{-- STORAGE --}}



                <div class="netasset-form-modal__field">



                    <label class="netasset-form-modal__label" for="edit_storage_gb">

                        Storage (GB)

                    </label>



                    <input class="netasset-form-modal__input"

                        type="number"

                        id="edit_storage_gb"

                        name="storage_gb"

                        min="1"

                    >



                </div>



            </div>



        </div>





        {{-- DESCRIPTION --}}



        <div class="vm-form-section">



            <div class="vm-form-section-title">

                DESCRIPTION

            </div>



            <div class="netasset-form-modal__field">



                <label class="netasset-form-modal__label" for="edit_description">

                    Description

                </label>



                <textarea class="netasset-form-modal__textarea"

                    id="edit_description"

                    name="description"

                    rows="3"

                    placeholder="Describe this virtual machine..."

                ></textarea>



            </div>



        </div>





        {{-- NOTES --}}



        <div class="vm-form-section">



            <div class="vm-form-section-title">

                NOTES

            </div>



            <div class="netasset-form-modal__field">



                <label class="netasset-form-modal__label" for="edit_notes">

                    Notes

                </label>



                <textarea class="netasset-form-modal__textarea"

                    id="edit_notes"

                    name="notes"

                    rows="3"

                    placeholder="Additional notes..."

                ></textarea>



            </div>



        </div>





        {{-- FOOTER --}}
            </form>
        </div>
        <footer class="netasset-form-modal__footer">
            <button type="button" class="netasset-modal__secondary-btn" data-close-modal="editVmModal">Cancel</button>
            <button type="submit" form="editVmForm" class="netasset-modal__primary-btn">Update VM</button>
        </footer>
    </div>
</dialog>
@endcan



{{-- =============================================================

     DELETE VM MODAL

\============================================================= --}}



@can('vms.delete')
<dialog id="deleteVmModal" class="netasset-delete-modal" aria-labelledby="deleteVmModalTitle">
    <div class="netasset-delete-modal__content">
        <header class="netasset-delete-modal__header">
            <div>
                <h2 class="netasset-delete-modal__title" id="deleteVmModalTitle">Delete Virtual Machine</h2>
                <p class="netasset-delete-modal__description">Confirm that you want to permanently delete this virtual machine.</p>
            </div>
            <button type="button" class="netasset-modal__close" data-close-modal="deleteVmModal" aria-label="Close">×</button>
        </header>
        <div class="netasset-delete-modal__body">




            <div class="netasset-delete-modal__warning">



                <div class="netasset-delete-modal__warning-title">

                    DELETE CONFIRMATION

                </div>



                <p class="netasset-delete-modal__warning-text">

                    You are about to permanently delete:

                </p>



                <div

                    class="netasset-delete-modal__target"

                    id="deleteVmName"

                >

                    -

                </div>



                <p class="netasset-delete-modal__warning-text">

                    This action cannot be undone. All configuration information

                    associated with this virtual machine will be removed.

                </p>



            </div>





            <div class="netasset-delete-modal__notice">

                <strong>Warning:</strong>

                Make sure this virtual machine is no longer required before

                continuing.

            </div>
        </div>
        <footer class="netasset-delete-modal__footer">
            <button type="button" class="netasset-delete-modal__cancel" data-close-modal="deleteVmModal">Cancel</button>
            <form id="deleteVmConfirmForm" method="POST" class="delete-vm-confirm-form">
                @csrf
                @method('DELETE')
                <button type="submit" class="netasset-delete-modal__confirm">Delete VM</button>
            </form>
        </footer>
    </div>
</dialog>
@endcan

@endsection






