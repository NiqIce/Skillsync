<nav class="navbar navbar-light bg-white rounded shadow-sm mb-4">

    <div class="container-fluid">

        <span class="navbar-brand">

            Welcome,
            <strong>{{ Auth::user()->name }}</strong>

        </span>

        <form action="{{ route('logout') }}" method="POST">

            @csrf

            <button class="btn btn-danger">

                Logout

            </button>

        </form>

    </div>

</nav>
