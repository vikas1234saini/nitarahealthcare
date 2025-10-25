@extends('front.inc.master')

@section('title')
Doctors of {{ $major->title }}
@endsection

@section('content')

    <div
        class="filteration d-flex gap-3 mb-3 flex-wrap justify-content-center justify-content-lg-start justify-content-md-start">
        
        <div class="dropdown">
            <button class="btn bg-blue btn-primary align-items-center d-flex gap-2 dropdown-toggle"
                type="button" data-bs-toggle="dropdown" aria-expanded="false">
                city
            </button>
            <ul class="dropdown-menu">
        <li><a class="dropdown-item" href="#">Gurugram</a></li>
                <li><a class="dropdown-item" href="#">Delhi</a></li>
                <li><a class="dropdown-item" href="#">Noida</a></li>
            </ul>
        </div>
        <div class="dropdown">
            <button class="btn bg-blue btn-primary align-items-center d-flex gap-2 dropdown-toggle"
                type="button" data-bs-toggle="dropdown" aria-expanded="false">
                Specializations
            </button>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="#">Action</a></li>
                <li><a class="dropdown-item" href="#">Another action</a></li>
                <li><a class="dropdown-item" href="#">Something else here</a></li>
            </ul>
        </div>
    </div>
    <div class="doctors-grid">

        @forelse ($doctors as $doctor)

        <div class="card p-2" style="width: 18rem;">
            <img src="../assets/images/major.jpg" class="card-img-top rounded-circle card-image-circle"
                alt="major">
            <div class="card-body d-flex flex-column gap-1 justify-content-center">
                <h4 class="card-title fw-bold text-center">{{ $doctor->name }}</h4>
                <h6 class="card-title fw-bold text-center">{{ $doctor->major->title }}</h6>
                <a href="{{ route('front.booking', $doctor) }}" class="btn btn-outline-primary card-button">Book an appointment</a>
            </div>
        </div>

        @empty

        <p>there are no doctors</p>
            
        @endforelse
        
    </div>
    <nav class="mt-5" aria-label="navigation">
        {{-- <ul class="pagination justify-content-center">
            <li class="page-item">
                <a class="page-link page-prev" href="#" aria-label="Previous">
                    <span aria-hidden="true">
                        < </span>
                </a>
            </li>
            <li class="page-item"><a class="page-link" href="#">1</a></li>
            <li class="page-item"><a class="page-link" href="#">2</a></li>
            <li class="page-item"><a class="page-link" href="#">3</a></li>
            <li class="page-item">
                <a class="page-link page-next" href="#" aria-label="Next">
                    <span aria-hidden="true"> > </span>
                </a>
            </li>
        </ul> --}}
        {{ $doctors->links() }}
    </nav>



@endsection