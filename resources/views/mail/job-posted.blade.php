<h2>
    {{ $job->title }}
</h2>

<p>
    here we are to live job on website.
</p>

<p>
    <a href="{{ url('/jobs/' . $job->id) }}">View your job listing</a>
</p>