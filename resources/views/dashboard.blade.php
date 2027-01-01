<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Document</title>
</head>

<body>
    <div class="container ">
        <div class="d-flex justify-content-between align-items-center">
            <h1>
                welcome
            </h1>


            <form action="/logout" method="POST">
                @csrf
                <button class="btn btn-primary">Log out</button>
            </form>
        </div>


        <div class="container mt-5">
            <div class="card shadow-sm">
                <div class="card-header">
                    <h4>Create Blog</h4>
                </div>

                <div class="card-body">
                    <form action="/blogs" method="POST">

                        @csrf

                        <div class="mb-3">
                            <label for="title" class="form-label">Blog Title</label>
                            <input type="text" name="title" id="title" class="form-control"
                                placeholder="Enter blog title" required>
                        </div>

                        <div class="mb-3">
                            <label for="body" class="form-label">Blog Body</label>
                            <textarea name="body" id="body" class="form-control" rows="6" placeholder="Write your blog here..."
                                required></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            Publish Blog
                        </button>

                    </form>
                </div>
            </div>
        </div>

        <div class="container mt-5 row">


            <h2>All posts</h2>
            @foreach ($posts as $post)
                <div class="col-12 col-md-6">
                    <div class="card p-2 my-2">
                        <div>
                            <div>
                                <h3>{{ $post['title'] }}</h3>
                                <p>{{ $post['body'] }}</p>
                            </div>
                            <div>
                                b
                            </div>
                        </div>


                    </div>

                </div>
            @endforeach

        </div>


    </div>

</body>

</html>
