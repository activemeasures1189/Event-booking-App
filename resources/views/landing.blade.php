<!doctype html>
<html lang="en" class="h-100">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Event Booking App</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
      html, body {
        height: 100%;
        color: #fff;
        text-align: center;
        background: url('{{ asset('images/event.jpeg') }}') no-repeat center center;
        background-size: cover;
        background-attachment: fixed;
        background-color: #212529;
      }

      .cover-container {
        max-width: 42em;
        padding: 2rem;
        backdrop-filter: brightness(0.9) blur(2px);
      }

      .nav-link {
        color: #fff !important;
      }

      .nav-link:hover,
      .nav-link:focus {
        color: #ddd !important;
      }

      .nav-link.active {
        border-bottom: 2px solid #fff;
      }

      .btn-light {
        font-weight: bold;
      }

      footer {
        margin-top: auto;
        padding: 2rem 0;
        color: #fff;
      }
    </style>
  </head>

  <body class="d-flex h-100 text-white bg-dark">
    <div class="cover-container d-flex w-100 h-100 p-3 mx-auto flex-column">
      <header class="mb-auto">
        <div class="d-flex justify-content-between align-items-center">
          <h3 class="mb-0">EventBooking App</h3>
          <nav class="nav nav-masthead justify-content-center">
            <a class="nav-link active" aria-current="page" href="{{ route('home') }}">Home</a>

            {{-- Show login/register for guests only --}}
            @guest
              <a class="nav-link" href="{{ route('login') }}">Login</a>
              <a class="nav-link" href="{{ route('register') }}">Register</a>
            @endguest

            {{-- Show username and logout when logged in --}}
            @auth
              <div class="dropdown">
                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                  {{ Auth::user()->name }}
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                  <li>
                    <a class="dropdown-item" href="{{ route('profile.edit') }}">Profile</a>
                  </li>
                  <li><hr class="dropdown-divider"></li>
                  <li>
                    <form method="POST" action="{{ route('logout') }}">
                      @csrf
                      <button type="submit" class="dropdown-item text-danger">Log Out</button>
                    </form>
                  </li>
                </ul>
              </div>
            @endauth
          </nav>
        </div>
      </header>

      <main class="px-3">
        <h1>Upcoming Events</h1>

        <div class="list-group text-start mt-4">
          @foreach($events as $event)
            <a href="{{ route('events.show', $event) }}" class="list-group-item list-group-item-action">
              <h5 class="mb-1">{{ $event->title }}</h5>
              <small class="text-muted">
                {{ $event->starts_at->format('d M Y, H:i') }} — {{ $event->location }}
              </small>
            </a>
          @endforeach
        </div>

        <div class="mt-4 d-flex justify-content-center">
          {{ $events->links('pagination::bootstrap-5') }}
        </div>
      </main>

      <footer>
        <p>Event Booking App by Saurabh Kothe, Student Id → s5442388</p>
      </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
