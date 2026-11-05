<x-page-index 
    :title="__('clients.guest_list')" 
    icon="users"
    :create-route="route('clients.list.add')"
    :create-permission="'clients.list.form'"
    :create-label="__('clients.add_guest')">

    <x-slot:filters>
        <x-datatable-filter seamless="true">
            <div class="col-md-3">
                <label class="form-label">{{ __('global.search') }}</label>
                <input type="text" name="search" class="form-control form-control-sm" placeholder="{{ __('global.search') }}">
            </div>

            <div class="col-md-3">
                <label class="form-label">{{ __('clients.guest_type') }}</label>
                <select name="guest_type[]" class="form-select form-select-sm multiple-select" multiple>
                    <option value="national">{{ __('clients.national') }}</option>
                    <option value="international">{{ __('clients.international') }}</option>
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label">{{ __('clients.country') }}</label>
                <input type="text" name="country" class="form-control form-control-sm" placeholder="{{ __('clients.country') }}">
            </div>

            <div class="col-md-3">
                <label class="form-label">{{ __('global.created_at') }}</label>
                <div class="input-group input-group-sm">
                    <input type="text" name="created_from" class="form-control form-control-sm pickadate" placeholder="dd-mm-yyyy" autocomplete="off">
                    <span class="input-group-text"><i data-lucide="calendar" style="width: 13px; height: 13px;"></i></span>
                    <input type="text" name="created_to" class="form-control form-control-sm pickadate" placeholder="dd-mm-yyyy" autocomplete="off">
                </div>
            </div>
        </x-datatable-filter>
    </x-slot:filters>

    <x-datatables :data="$dataTable" seamless="true" />
</x-page-index>
