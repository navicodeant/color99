<nav class="sidebar sidebar-offcanvas" id="sidebar">
    <ul class="nav">
        <li class="nav-item">
            <a class="nav-link" href="{{ route('dashboard') }}">
                <i class="mdi mdi-home menu-icon"></i>
                <span class="menu-title">Dashboard</span>
            </a>
        </li>
        {{-- <li class="nav-item">
            <a class="nav-link" data-toggle="collapse" href="#matka" aria-expanded="false" aria-controls="ui-basic">
                <i class="mdi mdi-circle-outline menu-icon"></i>
                <span class="menu-title">Delhi Game</span>
                <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="matka">
                <ul class="nav flex-column sub-menu">
                    <li class="nav-item"> <a class="nav-link"
                            href="{{ route('matka.index', ['game' => 9, 'date' => date('Y-m-d')]) }}">Jantari</a></li>
                    <li class="nav-item"> <a class="nav-link" href="{{ route('matka-result.index') }}">Result</a></li>
                </ul>
            </div>
        </li> --}}
        <li class="nav-item">
            <a class="nav-link" data-toggle="collapse" href="#diamond" aria-expanded="false" aria-controls="ui-basic">
                <i class="mdi mdi-view-headline menu-icon"></i>
                <span class="menu-title">Color Prediction</span>
                <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="diamond">
                <ul class="nav flex-column sub-menu">
                    <li class="nav-item"> <a class="nav-link" href="{{ route('jantari.index') }}">Jantari</a></li>
                    <li class="nav-item"> <a class="nav-link" href="{{ route('result.index') }}">Result</a></li>
                </ul>
            </div>
        </li>
        <!-- <li class="nav-item">
        <a class="nav-link" href="{{ route('jantari.index') }}">
          <i class="mdi mdi-view-headline menu-icon"></i>
          <span class="menu-title">Matka Jantari</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="{{ route('result.index') }}">
          <i class="mdi mdi-chart-arc menu-icon"></i>
          <span class="menu-title">Matka Result</span>
        </a>
      </li> -->


        <!-- <li class="nav-item">
        <a class="nav-link" href="{{ route('jantari.index') }}">
          <i class="mdi mdi-view-headline menu-icon"></i>
          <span class="menu-title">Jantari</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="{{ route('result.index') }}">
          <i class="mdi mdi-chart-arc menu-icon"></i>
          <span class="menu-title">Result</span>
        </a>
      </li> -->
        <li class="nav-item">
            <a class="nav-link" href="{{ route('adminAddMoney') }}">
                <i class="mdi mdi-grid-large menu-icon"></i>
                <span class="menu-title">Add Money <small>(Realtime)</small></span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('money.index') }}">
                <i class="mdi mdi-grid-large menu-icon"></i>
                <span class="menu-title">Add Money</span>
                <?php $totalAdd = App\models\Wallet::where('type', 'add_money')->where('status', 'process')->count(); ?>
                @if ($totalAdd > 0)
                    <span class="badge badge-pill badge-danger">{{ $totalAdd }}</span>
                @endif
            </a>
        </li>
        <!-- <li class="nav-item">
        <a class="nav-link" data-toggle="collapse" href="#withdraw" aria-expanded="false" aria-controls="ui-basic">
          <i class="mdi mdi-chart-pie menu-icon"></i>
          <span class="menu-title">Withdraw</span>
          <?php $totalWithdraw = App\models\Wallet::where('type', 'withdraw')->where('status', 'process')->count(); ?>
          @if ($totalWithdraw > 0)
<span class="badge badge-pill badge-danger">{{ $totalWithdraw }}</span>
@endif
          <i class="menu-arrow"></i>
        </a>
        <div class="collapse" id="withdraw">
          <ul class="nav flex-column sub-menu">
            <li class="nav-item"> <a class="nav-link" href="{{ route('withdraw.index', ['type' => Crypt::encrypt('1')]) }}">Paytm</a></li>
            <li class="nav-item"> <a class="nav-link" href="{{ route('withdraw.index', ['type' => Crypt::encrypt('2')]) }}">Bank</a></li>
          </ul>
        </div>
      </li> -->
        <li class="nav-item">
            <a class="nav-link" href="{{ route('withdraw.index') }}">
                <i class="mdi mdi-chart-pie menu-icon"></i>
                <span class="menu-title">Withdraw Request</span>
                <?php $totalWithdraw = App\models\Wallet::where('type', 'withdraw')->where('status', 'process')->count(); ?>
                @if ($totalWithdraw > 0)
                    <span class="badge badge-pill badge-danger">{{ $totalWithdraw }}</span>
                @endif
            </a>
        </li>

        <!-- <li class="nav-item">
        <a class="nav-link" href="{{ route('bets.index') }}">
          <i class="mdi mdi-grid-large menu-icon"></i>
          <span class="menu-title">Bets Calculator</span>
        </a>
      </li> -->
        <!-- <li class="nav-item">
          <a class="nav-link" href="{{ route('wallet.index', ['transection' => Crypt::encrypt('add_money'), 'by' => 'upi']) }}">
            <i class="mdi mdi-grid-large menu-icon"></i>
            <span class="menu-title">Add Money By UPI</span>
          </a>
        </li> -->
        <li class="nav-item">
            <a class="nav-link" data-toggle="collapse" href="#wallet" aria-expanded="false" aria-controls="ui-basic">
                <i class="mdi mdi-wallet-travel menu-icon"></i>
                <span class="menu-title">Wallet History</span>
                <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="wallet">
                <ul class="nav flex-column sub-menu">
                    <li class="nav-item"> <a class="nav-link"
                            href="{{ route('wallet.index', ['transection' => Crypt::encrypt('add_money')]) }}">Add
                            Money</a></li>
                    <li class="nav-item"> <a class="nav-link"
                            href="{{ route('wallet.index', ['transection' => Crypt::encrypt('withdraw')]) }}">Withdraw</a>
                    </li>
                    <li class="nav-item"> <a class="nav-link"
                            href="{{ route('wallet.index', ['transection' => Crypt::encrypt('game_play')]) }}">Game
                            Play</a></li>
                    <li class="nav-item"> <a class="nav-link"
                            href="{{ route('wallet.index', ['transection' => Crypt::encrypt('win'), 'type' => 'credit']) }}">Winner</a>
                    </li>
                </ul>
            </div>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('bets.index') }}">
                <i class="mdi mdi-chart-pie menu-icon"></i>
                <span class="menu-title">Bets History</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('user.index') }}">
                <i class="mdi mdi-account menu-icon"></i>
                <span class="menu-title">Users</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-toggle="collapse" href="#ui-basic" aria-expanded="false"
                aria-controls="ui-basic">
                <i class="mdi mdi-circle-outline menu-icon"></i>
                <span class="menu-title">Settings</span>
                <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="ui-basic">
                <ul class="nav flex-column sub-menu">
                    {{-- <li class="nav-item"> <a class="nav-link" href="{{route('payment-method.index')}}">Payment Methods</a></li> --}}
                    <li class="nav-item"> <a class="nav-link" href="{{ route('game-name.index') }}">Game Name</a>
                    </li>
                    <li class="nav-item"> <a class="nav-link" href="{{ route('game-timer.index') }}">Game Timer</a>
                    </li>
                    <li class="nav-item"> <a class="nav-link" href="{{ route('upi.index') }}">UPI</a></li>
                    <li class="nav-item"> <a class="nav-link" href="{{ route('setting.index') }}">Game Settings</a>
                    </li>
                    <!-- <li class="nav-item"> <a class="nav-link" href="{{ route('banner.index') }}">Banners</a></li> -->
                    <!-- <li class="nav-item"> <a class="nav-link" href="{{ route('how.index') }}">How to Use Links</a></li> -->
                    <li class="nav-item"> <a class="nav-link" href="{{ route('termcondition.index') }}">Terms &
                            Condition</a></li>

                </ul>
            </div>
        </li>
    </ul>
</nav>
