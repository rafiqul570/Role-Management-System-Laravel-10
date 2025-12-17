@extends('layouts.app')

@section('title', 'Home')

@section('content')

  <!-- Projects Section -->
  <section class="py-5 bg-light" id="projects">
    <div class="container">
      <h2 class="text-center mb-5" data-aos="fade-up">My Projects</h2>
      <div class="row g-4">
        @if($posts->isEmpty())
              
        <h2 class="mt-5">Data Not Found....</h2>
        
        @else
        
        @forelse($posts as $post)
        <div class="col-md-4 project-item" data-category="laravel" data-aos="fade-up">
    
          <div class="card project-card h-100">
              <img src="{{ asset('uploads/image/'.$post->post_image) }}" 
                   class="card-img-top" 
                   alt="Project">

              <div class="card-body text-center">
                  

                  <a href="{{route('frontend.projects.show')}}" class="btn btn-outline-primary btn-sm mt-2">
                      View Details
                  </a>
              </div>
            </div>
           </div>
         <div>

        <ul>
        @foreach(explode("\n", $post->short_description) as $feature)
            <li>✔ {{ trim($feature) }}</li>
        @endforeach
        </ul>

        </div>
        @endforeach
        @endif
      </div>
    </div>
  </section>


  <!-- Contact Section -->
  <section class="py-5" id="contact">
  <div class="container" data-aos="fade-up">
    <h2 class="text-center mb-4">Contact Me</h2>
    <form class="row g-3" action="{{ route('contact.store') }}" method="POST">
      @csrf
      <div class="col-md-6">
        <input type="text" name="name" class="form-control" placeholder="Your Name" required>
      </div>
      <div class="col-md-6">
        <input type="email" name="email" class="form-control" placeholder="Your Email" required>
      </div>
      <div class="col-md-6">
        <input type="number" name="phone" class="form-control" placeholder="Your Phone" required>
      </div>
      <div class="col-md-6">
        <input type="text" name="subject" class="form-control" placeholder="Subject" required>
      </div>
      <div class="col-12">
        <textarea class="form-control" name="message" rows="4" placeholder="Your Message" required></textarea>
      </div>
      <div class="col-12 text-center">
        <button type="submit" class="btn btn-dark px-5">Send</button>
      </div>
    </form>
  </div>
</section>
@endsection




