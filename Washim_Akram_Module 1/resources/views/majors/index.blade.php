<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Select My Major</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f7fb;
            margin: 0;
            padding: 0;
        }

        header {
            background: #172554;
            color: white;
            text-align: center;
            padding: 25px;
        }

        .container {
            max-width: 1000px;
            margin: 40px auto;
            padding: 20px;
        }

        .filters {
            display: flex;
            gap: 12px;
            margin: 20px 0 25px;
            flex-wrap: wrap;
        }

        .filters input,
        .filters select,
        .filters button {
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 7px;
            font-size: 15px;
        }

        .filters input {
            flex: 1;
            min-width: 200px;
        }

        .filters select {
            min-width: 180px;
        }

        .filters button {
            background: #1d4ed8;
            color: white;
            border: none;
            cursor: pointer;
        }

        .filters button:hover {
            background: #172554;
        }

        .major-list {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.08);
        }

        .card h2 {
            color: #1d4ed8;
        }

        .card p {
            color: #555;
            line-height: 1.6;
        }

        .card a {
            text-decoration: none;
        }

        .no-results {
            display: none;
            color: #dc2626;
            text-align: center;
            padding: 25px;
            background: white;
            border-radius: 10px;
        }
    </style>
</head>

<body>

    <header>
        <h1>Select My Major</h1>
        <p>Know Before You Choose</p>
    </header>

    <div class="container">
        <h2>Explore Your Majors</h2>

        <!-- Search and Filter -->
        <div class="filters">
            <input
                type="text"
                id="searchInput"
                placeholder="Search major by name..."
            >

            <select id="majorFilter">
                <option value="all">All Majors</option>
                @foreach($majors as $major)
                    <option value="{{ strtolower($major->name) }}">
                        {{ $major->name }}
                    </option>
                @endforeach
            </select>

            <button type="button" onclick="clearFilters()">
                Clear Filter
            </button>
        </div>

        <!-- Major Cards -->
        <div class="major-list" id="majorList">
            @foreach($majors as $major)
                <div class="card"
                     data-name="{{ strtolower($major->name) }}">
                    <a href="{{ url('/majors/' . $major->slug) }}">
                        <h2>{{ $major->name }}</h2>
                    </a>

                    <p>{{ $major->description }}</p>
                </div>
            @endforeach
        </div>

        <div class="no-results" id="noResults">
            No matching majors found.
        </div>
    </div>

    <script>
        const searchInput = document.getElementById('searchInput');
        const majorFilter = document.getElementById('majorFilter');
        const cards = document.querySelectorAll('.card');
        const noResults = document.getElementById('noResults');

        function filterMajors() {
            const searchText = searchInput.value.toLowerCase().trim();
            const selectedMajor = majorFilter.value;
            let visibleCount = 0;

            cards.forEach(card => {
                const majorName = card.dataset.name;

                const matchesSearch = majorName.includes(searchText);
                const matchesFilter =
                    selectedMajor === 'all' ||
                    majorName === selectedMajor;

                if (matchesSearch && matchesFilter) {
                    card.style.display = 'block';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });

            noResults.style.display =
                visibleCount === 0 ? 'block' : 'none';
        }

        function clearFilters() {
            searchInput.value = '';
            majorFilter.value = 'all';
            filterMajors();
        }

        searchInput.addEventListener('input', filterMajors);
        majorFilter.addEventListener('change', filterMajors);
    </script>

</body>
</html>
