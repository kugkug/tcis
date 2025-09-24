@include('components.partials.guest.header')

    <section class="content"> 
        <div class="container">
            <div class="card">
                <div class="card-body px-5">
                    <form>
                        <h4 class="card-title text-center w-100 my-5">Individual Importer/Exporter Registration</h4>
                        <div class="row">
                            <div class="col-md-1"></div>
                            <div class="col-md-10 col-sm-12 col-xs-12">
                                <div class="row mb-3">
                                    <div class="col-md-4">
                                        <button class="btn btn-info">UPLOAD AUTHORIZATION LETTER</button>
                                    </div>
                                    <div class="col-md-8">
                                        <div class="form-group">
                                            <label for="applicant_name">Company Code</label>
                                            <input type="text" class="form-control form-control-border form-control-sm px-0" placeholder="">    
                                        </div>
                                        <div class="form-group">
                                            <label for="applicant_name">Company Name</label>
                                            <input type="text" class="form-control form-control-border form-control-sm px-0" placeholder="">    
                                        </div>
                                        <div class="form-group">
                                            <label for="applicant_name">Company Email</label>
                                            <input type="text" class="form-control form-control-border form-control-sm px-0" placeholder="">    
                                        </div>
                                        <div class="form-group">
                                            <label for="applicant_name">Company Address</label>
                                            <input type="text" class="form-control form-control-border form-control-sm px-0" placeholder="">    
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="applicant_name">First Name</label>
                                            <input type="text" class="form-control form-control-border form-control-sm px-0" placeholder="">    
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="applicant_name">Middle Name</label>
                                            <input type="text" class="form-control form-control-border form-control-sm px-0" placeholder="">    
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="applicant_name">Last Name</label>
                                            <input type="text" class="form-control form-control-border form-control-sm px-0" placeholder="">    
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="applicant_name">Address</label>
                                            <input type="text" class="form-control form-control-border form-control-sm px-0" placeholder="">    
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="applicant_name">Email</label>
                                            <input type="text" class="form-control form-control-border form-control-sm px-0" placeholder="">    
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="applicant_name">Mobile Number</label>
                                            <input type="text" class="form-control form-control-border form-control-sm px-0" placeholder="">    
                                        </div>
                                    </div>
                                    
                                </div>

                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="applicant_name">TIN</label>
                                            <input type="text" class="form-control form-control-border form-control-sm px-0" placeholder="">    
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="applicant_name">Telephone Number</label>
                                            <input type="text" class="form-control form-control-border form-control-sm px-0" placeholder="">    
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="applicant_name">Fax Number</label>
                                            <input type="text" class="form-control form-control-border form-control-sm px-0" placeholder="">    
                                        </div>
                                    </div>
                                </div>
                                
                            </div>
                        </div>

                        <button class="btn btn-orange">REGISTER</button>
                    </form>
                </div>
            </div>
        </div>
    </section>
@include('components.partials.guest.footer')