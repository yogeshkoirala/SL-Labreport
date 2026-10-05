<!DOCTYPE html>
<html>
<head>

  <title>Movies API Using AJAX</title>

  <style>

    body {
      font-family: Arial;
      font-size: 70%;
    }

    table {
      border-collapse: collapse;
      width: 30%;
    }

    th, td {
      border: 1px solid #999;
      padding: 5px;
      text-align: left;
    }

    img {
      width: 50px;
      height: 65px;
      object-fit: cover;
    }

    button {
      padding: 8px 15px;
      margin-bottom: 15px;
      cursor: pointer;
    }

    .error {
      color: red;
      font-weight: bold;
    }

  </style>

</head>

<body>

  <h2>Movie List</h2>

  <button onclick="loadMovies()">Load Movies</button>

  <table>

    <thead>
      <tr>
        <th>ID</th>
        <th>Title</th>
        <th>Poster</th>
        <th>Year</th>
        <th>Genre</th>
        <th>Rating</th>
        <th>Director</th>
        <th>Country</th>
        <th>Language</th>
        <th>Actors</th>
      </tr>
    </thead>

    <tbody id="movies">
    </tbody>

  </table>

  <script>

    function loadMovies()
    {
      fetch("https://freetestapi.com/api/v1/movies")

        .then(response => {

          if (!response.ok)
            throw new Error("Network error");

          return response.json();

        })

        .then(movies => {

          if (!movies || movies.length == 0) {

            document.getElementById("movies").innerHTML =
              "<tr><td colspan='10' class='error'>Movies not available</td></tr>";

            return;
          }

          const rows = movies.map(movie => `

            <tr>

              <td>${movie.id ?? ""}</td>

              <td>${movie.title ?? ""}</td>

              <td>
                <img src="${movie.poster ?? ""}" alt="Poster">
              </td>

              <td>${movie.year ?? ""}</td>

              <td>${movie.genre ?? ""}</td>

              <td>${movie.rating ?? ""}</td>

              <td>${movie.director ?? ""}</td>

              <td>${movie.country ?? ""}</td>

              <td>${movie.language ?? ""}</td>

              <td>
                ${Array.isArray(movie.actors)
                  ? movie.actors.join(", ")
                  : movie.actors ?? ""}
              </td>

            </tr>

          `).join("");

          document.getElementById("movies").innerHTML = rows;

        })

        .catch(error => {

          document.getElementById("movies").innerHTML =
            "<tr><td colspan='10' class='error'>Movies not available</td></tr>";

          console.error(error);

        });
    }

  </script>

</body>
</html>
