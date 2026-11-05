<x-app-layout>
    <x-form.layout :form="$form">
        <div class="container-fluid py-3">

            <div class="row g-3" id="pos-interface">

                <div class="col-lg-8">
                    @include('tenancies.partials.property-pos-grid')
                </div>

                <div class="col-lg-4">
                    @include('tenancies.partials.tenancy-pos-panel')
                </div>

            </div>

        </div>
    </x-form.layout>
</x-app-layout>
