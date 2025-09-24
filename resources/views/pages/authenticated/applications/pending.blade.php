@include('components.partials.auth.header')
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-outline card-warning">
                        
                        <div class="card-body">                            
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>Reference Number</th>
                                            <th>Applicant Name</th>
                                            <th>Email</th>
                                            <th>Product/Trade Name</th>
                                            <th>Application Date</th>
                                            <th>Date Elapsed</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- Example row, replace with dynamic data as needed -->
                                        <tr>
                                            <td>REF123456</td>
                                            <td>John Doe</td>
                                            <td>john.doe@email.com</td>
                                            <td>Sample Product</td>
                                            <td>2024-06-01</td>
                                            <td>10 days</td>
                                            <td><span class="badge badge-success">Accepted</span></td>
                                            <td>
                                                <a href="#" class="text-info mr-2">
                                                    <i class="fa fa-eye"></i>
                                                </a>

                                                <a href="#" class="text-primary mr-2">
                                                    <i class="fa fa-download"></i>
                                                </a>
                                            </td>
                                        </tr>
                                        <!-- End example row -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@include('components.partials.auth.footer')

<script>
    $(document).ready(function() {
        $('.table').DataTable({
            "paging": true,
            "lengthChange": true,
            "searching": true,
            "ordering": true,
            "info": true,
            "autoWidth": true,
            "responsive": true,
        });
    });
</script>