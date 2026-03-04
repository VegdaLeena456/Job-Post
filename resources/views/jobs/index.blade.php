@extends('layout.index')

@section('content')

    <div class="container">
        <div class="row">

            <div class="col-12">
                <div class="row justify-content-center">
                    <div class="col-12 d-flex justify-content-between align-items-center">
                        <h1 class="my-3">{{ __('messages.job_listing') }} </h1>
                        <button type="button" class="btn btn-success my-3" data-bs-toggle="modal"
                            data-bs-target="#createJobModal">+ Create job</button>
                        <?php
                        $languageName = [
                            'en' => 'English', 
                            'ko' => 'Korean'
                        ];
                        $currentLang = session('locale', 'en');
                        ?>
                        <div class="dropdown">
                            <button class="btn btn-light border  dropdown-toggle" type="button" data-bs-toggle="dropdown"
                                aria-expanded="false">
                                {{ $languageName[$currentLang] ?? 'English' }}
                            </button>
                            Current Locale: {{ app()->getLocale() }}
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item {{ $currentLang == 'en' ? 'active' : '' }} " href=" {{ route('change-language', 'en') }} ">English</a></li>
                                <li><a class="dropdown-item {{ $currentLang == 'ko' ? 'active' : ' ' }} " href=" {{route('change-language', 'ko')}} ">Korean</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <hr>
                <div class="row">
                    @foreach ($jobs as $job)
                        <div class="col-4">
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="text-center"> {{ $job->title }} </h4>
                                </div>
                                <div class="card-body">
                                    <p>Company: {{ $job->company }}</p>
                                    <p>Location: {{ $job->location }}</p>
                                    <p>Salary: {{ $job->salary }}</p>
                                </div>
                                <div class="card-footer background-transparent">
                                    <button type="button" class="btn btn-success my-3" data-bs-toggle="modal"
                                        data-bs-target="#editJobModal{{ $job->id }}">Edit</button>
                                    <button type="button" class="btn btn-danger my-3 " data-bs-toggle="modal"
                                        data-bs-target="#deleteJobModal{{ $job->id }}">Delete</button>
                                </div>
                            </div>
                        </div>
                </div>
            </div>

            <!-- Edit form -->

            <div class="modal fade" id="editJobModal{{ $job->id }}" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <form action="{{ route('jobs.update', $job->id) }}" method="post">
                            @csrf
                            @method('PUT')
                            <div class="modal-header">
                                Edit Job
                            </div>
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label for="title">Job Title</label>
                                    <input type="text" name="title" placeholder="Enter Job Title" class="form-control"
                                        required value="{{ $job->title }}">
                                </div>
                                <div class="mb-3">
                                    <label for="title">Company Name</label>
                                    <input type="text" name="company" placeholder="Enter Job Title" class="form-control"
                                        required value="{{ $job->company }}">
                                </div>
                                <div class="mb-3">
                                    <label for="title">Location</label>
                                    <input type="text" name="location" placeholder="Enter Job Title" class="form-control"
                                        required value="{{ $job->location }}">
                                </div>
                                <div class="mb-3">
                                    <label for="title">Salary</label>
                                    <input type="text" name="salary" placeholder="Enter Job Title" class="form-control"
                                        required value="{{ $job->salary }}">
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" data-bs-dismiss="modal" class="btn btn-secondary">Back</button>
                                <button type="submit" class="btn btn-success">Update</button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>


            <div class="modal fade" id="deleteJobModal{{ $job->id }}" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <form action="{{ route('jobs.delete', $job->id) }}" method="POST">
                            @csrf
                            @method('DELETE')

                            <div class="modal-header">
                                <h5 class="modal-title text-danger">Delete Job</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>

                            <div class="modal-body">
                                <p>
                                    Are you sure you want to delete
                                    <strong>{{ $job->title }}</strong>?
                                </p>
                            </div>

                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                    Cancel
                                </button>
                                <button type="submit" class="btn btn-danger">
                                    Yes, Delete
                                </button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Create form  -->
    <div class="modal fade" id="createJobModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('jobs.store') }}" method="post">
                    @csrf
                    <div class="modal-header">
                        Create-job
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="title">Job Title</label>
                            <input type="text" name="title" placeholder="Enter Job Title" class="form-control"
                                required>
                        </div>
                        <div class="mb-3">
                            <label for="title">Company Name</label>
                            <input type="text" name="company" placeholder="Enter Job Title" class="form-control"
                                required>
                        </div>
                        <div class="mb-3">
                            <label for="title">Location</label>
                            <input type="text" name="location" placeholder="Enter Job Title" class="form-control"
                                required>
                        </div>
                        <div class="mb-3">
                            <label for="title">Salary</label>
                            <input type="text" name="salary" placeholder="Enter Job Title" class="form-control"
                                required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" data-bs-dismiss="modal" class="btn btn-secondary">Back</button>
                        <button type="submit" class="btn btn-success">Save</button>
                    </div>

                </form>
            </div>
        </div>
    </div>
