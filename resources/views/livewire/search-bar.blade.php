<div>
    <form class="d-none d-sm-inline-block form-inline mr-auto ml-md-5 my-2 my-md-0 mw-100 navbar-search"
        role="search" action="{{ route('search') }}" method="GET">
        
        <div class="input-group" style="position: relative; width: 450px;"> 
            <!-- adjust width if needed -->
            
            <input wire:model.live="search" type="search"
                class="form-control bg-light small fw-bold"
                name="search" placeholder="Search courses here..."
                aria-label="Search" aria-describedby="basic-addon2" style="border-radius: 0;">

            <!-- Dropdown placed EXACTLY under input -->
            <div style="
                position: absolute;
                top: 100%;
                left: 0;
                width: 100%;
                max-height: 250px;
                overflow-y: auto;
                background: white;
                border: 1px solid #ddd;
                border-top: none;
                z-index: 9999;
            ">
                @foreach ($course_list as $course)
                    <div>
                        <a href="{{ route('search', ['search' => $course->title]) }}" style="padding: 8px 12px; border-bottom: 1px solid #eee; color: #000; text-decoration: none">
                            {{ $course->title }}
                        </a>
                    </div>
                @endforeach
            </div>

        </div>

    </form>
</div>
