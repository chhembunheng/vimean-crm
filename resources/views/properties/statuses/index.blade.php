<x-page-index 
    :title="__('properties.room_statuses')" 
    icon="tag"
    :create-route="route('properties.status.add')"
    :create-permission="'properties.status.form'"
    :create-label="__('properties.add_room_status')">

    <x-slot:filters>
        <x-datatable-filter seamless="true">
            <div class="col-md-4">
                <label class="form-label">{{ __('global.search') }}</label>
                <input type="text" name="search" class="form-control form-control-sm" placeholder="{{ __('global.search') }}">
            </div>

            <div class="col-md-4">
                <label class="form-label">{{ __('properties.active_status') }}</label>
                <select name="is_active[]" class="form-select form-select-sm multiple-select" multiple>
                    <option value="1">{{ __('properties.active') }}</option>
                    <option value="0">{{ __('properties.inactive') }}</option>
                </select>
            </div>
        </x-datatable-filter>
    </x-slot:filters>

    <x-datatables :data="$dataTable" seamless="true" />
</x-page-index>
