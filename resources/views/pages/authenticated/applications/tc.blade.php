@include('components.partials.auth.header')
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-2"></div>
                <div class="col-md-8">
                    <form>
                        <div class="card">
                            <div class="card-body p-0">
                                <h3 class="card-title text-center w-100 my-4">Application for Advance Ruling on Tariff Classification</h3>
                                <div class="row mt-5">
                                    <div class="col-md-12">
                                        <ul class="nav nav-tabs d-flex justify-content-between ul-tab-menu">
                                            <li class="nav-item">
                                                <a class="nav-link text-sm active" data-toggle="pill" href="#div-tab-applicant-details" role="tab" aria-controls="div-tab-applicant-details" aria-selected="false">
                                                    APPLICANTS DETAILS
                                                </a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link text-sm" data-toggle="pill" href="#div-tab-contact-person" role="tab" aria-controls="div-tab-contact-person" aria-selected="false">
                                                    CONTACT PERSON
                                                </a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link text-sm"  data-toggle="pill" href="#div-tab-details-goods" role="tab" aria-controls="div-tab-details-goods" aria-selected="false">
                                                    DETAILS OF GOODS
                                                </a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link text-sm"  data-toggle="pill" href="#div-tab-submit-enclosures" role="tab" aria-controls="div-tab-submit-enclosures" aria-selected="true">
                                                    SUBMIT ENCLOSURES
                                                </a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link text-sm" data-toggle="pill" href="#div-tab-signed-application" role="tab" aria-controls="div-tab-signed-application" aria-selected="true">
                                                    SIGNED APPLICATION
                                                </a>
                                            </li>
                                        </ul>
                                        
                                        
                                        <div class="tab-content">
                                            <div class="tab-pane fade p-5 active show" id="div-tab-applicant-details" role="tabpanel" aria-labelledby="div-tab-applicant-details-tab">
                                                <form>
                                                    <h4 class="card-title text-center w-100 my-2">Applicant's Detail</h4>
                                                    <div class="row">
                                                        <div class="col-md-2"></div>
                                                        <div class="col-md-8 col-sm-12 col-xs-12">
                                                            <div class="form-group form-group-with-icon">
                                                                <i class="fas fa-user icon"></i>
                                                                <div class="form-control-wrapper">
                                                                    <label for="applicant_name">Applicant Name</label>
                                                                    <input type="text" class="form-control form-control-border form-control-sm px-0" placeholder="">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="row">
                                                        <div class="col-md-2"></div>
                                                        <div class="col-md-8 col-sm-12 col-xs-12">
                                                            <div class="form-group form-group-with-icon">
                                                                <i class="fas fa-house-user icon"></i>
                                                                <div class="form-control-wrapper">
                                                                    <label for="applicant_name">Applicant's Address</label>
                                                                    <input type="text" class="form-control form-control-border form-control-sm px-0" placeholder="">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="row">
                                                        <div class="col-md-2"></div>
                                                        <div class="col-md-8 col-sm-12 col-xs-12">
                                                            <div class="form-group form-group-with-icon">
                                                                <i class="fas fa-envelope icon"></i>
                                                                <div class="form-control-wrapper">
                                                                    <label for="applicant_name">Applicant's Email</label>
                                                                    <input type="text" class="form-control form-control-border form-control-sm px-0" placeholder="">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="row">
                                                        <div class="col-md-2"></div>
                                                        <div class="col-md-8 col-sm-12 col-xs-12">
                                                            <div class="form-group form-group-with-icon">
                                                                <i class="fas fa-id-card icon"></i>
                                                                <div class="form-control-wrapper">
                                                                    <label for="applicant_name">Applicant's TIN</label>
                                                                    <input type="text" class="form-control form-control-border form-control-sm px-0" placeholder="">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="row">
                                                        <div class="col-md-2"></div>
                                                        <div class="col-md-8 col-sm-12 col-xs-12">
                                                            <div class="form-group form-group-with-icon">
                                                                <i class="fas fa-phone-alt icon"></i>
                                                                <div class="form-control-wrapper">
                                                                    <label for="applicant_name">Applicant's Telephone Number</label>
                                                                    <input type="text" class="form-control form-control-border form-control-sm px-0" placeholder="">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="row">
                                                        <div class="col-md-2"></div>
                                                        <div class="col-md-8 col-sm-12 col-xs-12">
                                                            <div class="form-group form-group-with-icon">
                                                                <i class="fas fa-fax icon"></i>
                                                                <div class="form-control-wrapper">
                                                                    <label for="applicant_name">Applicant's Fax Number</label>
                                                                    <input type="text" class="form-control form-control-border form-control-sm px-0" placeholder="">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <button class="btn btn-outline-primary float-right">Next</button>
                                                </form>
                                            </div>
                                            <div class="tab-pane fade p-5 " id="div-tab-contact-person" role="tabpanel" aria-labelledby="div-tab-contact-person-tab">
                                                <form>
                                                    <h4 class="card-title text-center w-100 my-4">Fill our Contact Person (for technical information)</h4>
                                                    <div class="row">
                                                        <div class="col-md-2"></div>
                                                        <div class="col-md-8 col-sm-12 col-xs-12">
                                                            <div class="form-group form-group-with-icon">
                                                                <i class="fas fa-user icon"></i>
                                                                <div class="form-control-wrapper">
                                                                    <label for="applicant_name">Contact Name</label>
                                                                    <input type="text" class="form-control form-control-border form-control-sm px-0" placeholder="">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="row">
                                                        <div class="col-md-2"></div>
                                                        <div class="col-md-8 col-sm-12 col-xs-12">
                                                            <div class="form-group form-group-with-icon">
                                                                <i class="fas fa-house-user icon"></i>
                                                                <div class="form-control-wrapper">
                                                                    <label for="applicant_name">Contact Address</label>
                                                                    <input type="text" class="form-control form-control-border form-control-sm px-0" placeholder="">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="row">
                                                        <div class="col-md-2"></div>
                                                        <div class="col-md-8 col-sm-12 col-xs-12">
                                                            <div class="form-group form-group-with-icon">
                                                                <i class="fas fa-envelope icon"></i>
                                                                <div class="form-control-wrapper">
                                                                    <label for="applicant_name">Contact Email</label>
                                                                    <input type="text" class="form-control form-control-border form-control-sm px-0" placeholder="">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="row">
                                                        <div class="col-md-2"></div>
                                                        <div class="col-md-8 col-sm-12 col-xs-12">
                                                            <div class="form-group form-group-with-icon">
                                                                <i class="fas fa-phone-alt icon"></i>
                                                                <div class="form-control-wrapper">
                                                                    <label for="applicant_name">Contact Telephone Number</label>
                                                                    <input type="text" class="form-control form-control-border form-control-sm px-0" placeholder="">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="row">
                                                        <div class="col-md-2"></div>
                                                        <div class="col-md-8 col-sm-12 col-xs-12">
                                                            <div class="form-group form-group-with-icon">
                                                                <i class="fas fa-fax icon"></i>
                                                                <div class="form-control-wrapper">
                                                                    <label for="applicant_name">Contact Fax Number</label>
                                                                    <input type="text" class="form-control form-control-border form-control-sm px-0" placeholder="">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <button class="btn btn-outline-primary float-right">Next</button>
                                                </form>
                                            </div>
                                            
                                            <div class="tab-pane fade p-5 " id="div-tab-details-goods" role="tabpanel" aria-labelledby="div-tab-details-goods-tab">
                                                <form>
                                                    <h4 class="card-title text-center w-100 my-4">Provide us the details of your good</h4>
                                                    <div class="row">
                                                        <div class="col-md-2"></div>
                                                        <div class="col-md-8 col-sm-12 col-xs-12">
                                                            <div class="form-group">
                                                                <div class="form-control-wrapper">
                                                                    <label for="applicant_name">Product/Trade Name</label>
                                                                    <input type="text" class="form-control form-control-border form-control-sm px-0" placeholder="">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="row">
                                                        <div class="col-md-2"></div>
                                                        <div class="col-md-8 col-sm-12 col-xs-12">
                                                            <div class="form-group">
                                                                <div class="form-control-wrapper">
                                                                    <label for="applicant_name">Brand/Model Number</label>
                                                                    <input type="text" class="form-control form-control-border form-control-sm px-0" placeholder="">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="row">
                                                        <div class="col-md-2"></div>
                                                        <div class="col-md-8 col-sm-12 col-xs-12">
                                                            <div class="form-group">
                                                                <div class="form-control-wrapper">
                                                                    <label for="applicant_name">Manufacturer/Supplier</label>
                                                                    <input type="text" class="form-control form-control-border form-control-sm px-0" placeholder="">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="row">
                                                        <div class="col-md-2"></div>
                                                        <div class="col-md-8 col-sm-12 col-xs-12">
                                                            <div class="form-group">
                                                                <div class="form-control-wrapper">
                                                                    <label for="applicant_name">Expected Date of Exportation</label>
                                                                    <input type="text" class="form-control form-control-border form-control-sm px-0" placeholder="">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    
                                                    <button class="btn btn-outline-primary float-right">Next</button>
                                                </form>
                                            </div>
                                                                   
                                            <div class="tab-pane fade p-5" id="div-tab-submit-enclosures" role="tabpanel" aria-labelledby="div-tab-submit-enclosures-tab">
                                                <form>
                                                    <h4 class="card-title text-center w-100 ">
                                                        <p>Please Upload Enclosures</p>
                                                        <p>Note: Overall size of files should not exceed 25MB</p>
                                                        <p>Avoid high resolution images</p>
                                                    </h4>
                                                    <button class="btn btn-outline-primary float-right mb-4">Next</button>
                                                </form>
                                            </div>
                                            <div class="tab-pane fade p-5 " id="div-tab-signed-application" role="tabpanel" aria-labelledby="div-tab-signed-application-tab">
                                                <form>
                                                    <h4 class="card-title text-center w-100 my-2">SIGNED APPLICATION</h4>
                                                    
                                                    <button class="btn btn-outline-primary float-right mb-4">Finish</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                {{-- <div class="row">
                                    <div class="col-12">
                                        <label for="applicant_name">Applicant Name</label>
                                        <input type="text" class="form-control" id="applicant_name" name="applicant_name">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12">
                                        <label for="applicant_name">Applicant Name</label>
                                        <input type="text" class="form-control" id="applicant_name" name="applicant_name">
                                    </div>
                                </div>
                                 --}}
                            </div>
                        </div>
                    </form>
                </div>
                <div class="col-md-1"></div>
            </div>
        </div>
    </section>
@include('components.partials.auth.footer')