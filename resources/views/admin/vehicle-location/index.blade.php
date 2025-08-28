@extends('brackets/admin-ui::admin.layout.default')
<style>

.map_driver_detail {
    font-family: Arial, sans-serif;
    font-size: 14px;
    color: #333;
    max-width: 250px;
    line-height: 1;
}

.map_driver_detail ul {
    padding: 0;
    margin: 0;
    list-style: none;
}

.map_driver_detail li {
    margin-bottom: 8px;
    display: flex;
    align-items: center;
}

.map_driver_detail i {
    margin-right: 10px;
    width: 20px; /* Adjust icon width */
    text-align: center;
}

.map_driver_detail span {
    flex: 1; /* Take remaining space */
}

.list-unstyled {
    list-style: none;
    padding-left: 0;
}

.mb-0 {
    margin-bottom: 0 !important;
}

</style>

<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

@section('title',  trans('Vehicle Location') )

@section('body')

    <vehicle-location-listing
        :data="{{ $data->toJson() }}"
        :url="'{{ url('admin/vehicle-locations') }}'"
        :map_vehicles="{{$map_vehicles->toJson()}}"
        inline-template>

        <div class="row">
            <div class="col">
                <div class="card">
                    <div class="card-header">
                        <i class="fa fa-align-justify"></i> {{ trans('Vehicle Location') }}
                        <!-- <a class="btn btn-primary btn-spinner btn-sm pull-right m-b-0" href="{{ url('admin/vehicle-locations/create') }}" role="button"><i class="fa fa-plus"></i>&nbsp; {{ trans('admin.vehicle-location.actions.create') }}</a> -->
                    </div>
                    <div class="card-body" v-cloak>
                        <div class="card-block">
                            <!-- <form @submit.prevent="">
                                <div class="row justify-content-md-between">
                                    <div class="col col-lg-7 col-xl-5 form-group">
                                        <div class="input-group">
                                            <input class="form-control" placeholder="{{ trans('brackets/admin-ui::admin.placeholder.search') }}" v-model="search" @keyup.enter="filter('search', $event.target.value)" />
                                            <span class="input-group-append">
                                                <button type="button" class="btn btn-primary" @click="filter('search', search)"><i class="fa fa-search"></i>&nbsp; {{ trans('brackets/admin-ui::admin.btn.search') }}</button>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-sm-auto form-group ">
                                        <select class="form-control" v-model="pagination.state.per_page">
                                            
                                            <option value="10">10</option>
                                            <option value="25">25</option>
                                            <option value="100">100</option>
                                        </select>
                                    </div>
                                </div>
                            </form> -->
                            <div id="map" style="height: 500px;"></div>
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </vehicle-location-listing>

@endsection

<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDTSKbF3tjgvdx4oCPcJ7Fc-PhwCugkZm4&libraries=places"></script>

<script>
    function reloadCardBody() {
        const cardBody = document.getElementById('card-body');
        // console.log('calledd',cardBody);
        // Logic to reload or update the content goes here
        // For example, if you want to refresh the map:
        // cardBody.innerHTML = ''; // Clear existing content if needed
        // Initialize or refresh the map
        // initMap(); // Assume initMap is a function that initializes or refreshes the map
    }

    // Set interval to reload the card body every 5 seconds (5000 milliseconds)
    setInterval(reloadCardBody, 1000);

</script>

<style>
.custom-iw {
    max-width: 220px;
    padding: 6px 8px;
    font-size: 13px;
    font-family: 'Arial', sans-serif;
    color: #333;
    line-height: 1.4em;
    border-radius: 8px;
    overflow: hidden;
}

.vehicle-popup {
    font-size: 13px !important;
    color: #333 !important;
    font-family: 'Arial', sans-serif !important;
    line-height: 1.4em !important;
}
.gm-style-iw {
    max-width: 240px !important;
    padding: 12px 16px !important;
    background: #fff !important;
    border-radius: 10px !important;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15) !important;
    font-family: 'Segoe UI', Tahoma, sans-serif !important;
    font-size: 14px !important;
    color: #333 !important;
    line-height: 1.5 !important;
    overflow: hidden !important;
}

.gm-style-iw-d {
    max-height: none !important;
    overflow: hidden !important;
}

.map_driver_detail {
    padding-top: 4px;
}

.map_driver_detail strong {
    font-weight: 600;
    color: #1e88e5;
}

.map_driver_detail p {
    margin: 0 0 6px;
    padding: 0;
}

.gm-ui-hover-effect {
    background: transparent !important;
    border: none !important;
    width: 24px !important;
    height: 24px !important;
    top: -5px !important;
    right: -5px !important;
    padding: 0 !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    box-shadow: none !important;
    opacity: 0.6;
    transition: opacity 0.2s ease;
}

.gm-ui-hover-effect:hover {
    opacity: 1;
}

.gm-ui-hover-effect > span,
.gm-ui-hover-effect > img {
    width: 16px !important;
    height: 16px !important;
    margin: 0 !important;
    pointer-events: none !important;
}
</style>