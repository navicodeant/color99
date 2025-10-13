<!-- plugins:js -->
<script src="{{ url('assets/vendors/base/vendor.bundle.base.js') }}"></script>
<!-- endinject -->
<!-- Plugin js for this page-->
<script src="{{ url('assets/vendors/chart.js/Chart.min.js') }}"></script>
<script src="{{ url('assets/vendors/datatables.net/jquery.dataTables.js') }}"></script>
<script src="{{ url('assets/vendors/datatables.net-bs4/dataTables.bootstrap4.js') }}"></script>


<!-- End plugin js for this page-->
<!-- inject:js -->
<script src="{{ url('assets/js/off-canvas.js') }}"></script>
<script src="{{ url('assets/js/hoverable-collapse.js') }}"></script>
<script src="{{ url('assets/js/template.js') }}"></script>
<!-- endinject -->
<!-- Custom js for this page-->
<script src="{{ url('assets/js/dashboard.js') }}"></script>
<script src="{{ url('assets/js/data-table.js') }}"></script>
<script src="{{ url('assets/js/jquery.dataTables.js') }}"></script>
<script src="{{ url('assets/js/dataTables.bootstrap4.js') }}"></script>
@yield('script')

<script>
    function get() {
            $.get("/api/v1/game/time", function(data) {
                console.log(data);
                var interval = setInterval(function() {
                    data.end = data.end.replace(' ', "T")

                    var dedline = new Date(data.end).getTime();
                    var now = new Date().getTime();
                    var t = dedline - now;
                    // var t = data.endString;
                    var hours = Math.floor((t % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                    var minutes = Math.floor((t % (1000 * 60 * 60)) / (1000 * 60));
                    var seconds = Math.floor((t % (1000 * 60)) / 1000);
                    if (minutes == 0 && seconds <= 0 && seconds >= 0) {
                        window.location.reload();
                    }
                    if (minutes != 0 || seconds != 0 && minutes >= 0 && seconds >= 0) {
                        var time = hours + ":" + (minutes < 10 ? '0' + minutes : minutes) + ":" + (seconds <
                            10 ? '0' + seconds : seconds);
                        $(".countdown").html(time);
                    } else {
                        clearInterval(interval);
                        get();
                    }
                }, 1000);
            })
        }
    get();
</script>
