@include('components.partials.guest.header')

    <section class="content"> 
        <div class="container">
            <h3 class="text-center my-5 font-weight-normal">Select Registration Type</h3>
            <div class="row mb-3">
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body text-center rounded-0 shadow-lg d-flex flex-column justify-content-center align-items-center" style="height: 280px">
                            <div class="mb-3 icon-container-rounded">
                                <i class="fa fa-building" style="font-size: 50px;"></i>
                            </div>
                            <a href={{ route('company-registration')}} class="btn btn-orange">COMPANY IMPORTER/EXPORTER</a>
                        </div>
                        
                    </div>
                </div>
    
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body text-center rounded-0 shadow-lg d-flex flex-column justify-content-center align-items-center" style="height: 280px">
                            <div class="mb-3 icon-container-rounded">
                                <i class="fas fa-id-badge" style="font-size: 50px;"></i>
                            </div>
                            <a href={{ route('authorized-registration')}} class="btn btn-orange">AUTHORIZED REPRESENTATIVE</a>
                        </div>
                        
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body text-center rounded-0 shadow-lg d-flex flex-column justify-content-center align-items-center" style="height: 280px">
                            <div class="mb-3 icon-container-rounded">
                                <i class="fa fa-user" style="font-size: 50px;"></i>
                            </div>
                            <a href={{ route('individual-registration')}} class="btn btn-orange">INDIVIDUAL IMPORTER/EXPORTER</a>
                        </div>
                        
                    </div>
                </div>
                <div class="col-md-3"></div>
            </div>
        </div>
    </section>
@include('components.partials.guest.footer')