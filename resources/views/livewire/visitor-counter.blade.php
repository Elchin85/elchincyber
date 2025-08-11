<div>

    <div class="container my-5">
        <div class="row">
            <div class="col-12">
                <h3 class="text-center mb-4 text-accent">
                    <i class="fas fa-chart-bar me-2"></i>
                    Canlı Statistika
                </h3>

                <div wire:poll.10s>
                    <p>Aktiv Ziyarətçilər: {{ $activeVisitors }}</p>
                    <p>Bugünkü Ziyarətçilər: {{ $todayVisitors }}</p>
                    <p>Ümumi Ziyarətçilər: {{ $totalVisitors }}</p>
                </div>

            </div>
        </div>
    </div>

</div>
