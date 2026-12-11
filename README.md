<img src="./resources/yrgopelago-mixed-blue-orange.png" width="100%">

# 28 - Yrgopelago

Wouldn't it be nice to have your own island, with your own hotel on it? Wouldn't it be nice if there were about twelve other islands in the neigbourhood so you could travel around?

Yeah, it would be nice.

## Assignment

You need to do the following:

- Create or imagine your own island. Pick from your own imagination or check out [a list of fictional islands](https://en.wikipedia.org/wiki/List_of_fictional_islands)
- Find a name for your hotel.
- Setup a subdomain for your site, preferably on your one.com-account.
- Use your startcode at [the central bank of yrgopelago](https://www.yrgopelago.se/centralbank) to get your own, secret and extremly valuable API_KEY. Please keep it in the `.env` in your project.
- Build a website or just a single web page for your hotel (see requirements below)
- Register your island and hotel at [the central bank of yrgopelago](https://www.yrgopelago.se/centralbank) using your API_KEY
- Create a database for your hotel, so that you can store information about your visitors arrival and departure date, which room they will be staying in, which features they will be using and such information.

## Requirements

Below you'll find a list of requirements which need to be fulfilled in order to complete the project.

- The application should be developed using HTML, CSS, SQL and PHP. Add a bit of javaScript if needed.

- Only desktop. No mobile.

- The application should be using a SQL (sqlite, MySQL etc) database.

- The application code should be pushed to a repository on GitHub. Please enter the url to your repo and your hotel in your `yrgopelago.md` in your feedback-repo. If your yrgopelago-repo is private, you should invite `hassehulabeck` as collaborator. 

- The project should declare strict types in files containing only PHP code.

- The project should not include any coding errors, warning or notices.

- The repository should have at least 20 commits.

- The repository must contain a `README.md` file with a description of the project and possibly instructions for installation (if needed).

- The repository must contain a `LICENSE` file.

- You must follow the four hotel rules below

- You must perform a code review on another students project. Add at least 5 comments to the student's `README.md` file through a pull request. Give feedback to the student below your name. The last student gives feedback to the first student in the list. It's a good thing to make your repo public before we **all perform this together after the showdown at january 11th**. A code review line could look like this:

  ```bash
  booking.php:10-21 - Your solution seems to be working, but instead of these rows, use the built-in function trim() instead.
  ```

### Hotel managers

- Elin Olsson
- Jessica Björck
- Eunice Tumwesigye
- Mattias Holgersson
- Oliwia Teresa Gnaczynska
- Ivar Fransson Larsson
- Ema Nilsson
- Ida Karlsson Hägg
- Elin Fridén
- Jenny Odh
- Philip Kareld
- Henrik Hua
- Melker Stenberg Sanne

## The four hotel rules

1. Every hotel has exactly three single rooms (budget, standard and luxury), so you can only have three guests at the same time.

2. Every hotel can offer features. These must be from the grid described below, both to category and tier.

3. The hotel website must have a form where visitors can book a room.

4. As a manager, you will check for how many stars your hotel is qualified to, and the hotel website should display this info.

### Features

The feature grid is:

  ```php
$featureGrid = [
    'water' => [
        'economy' => 'pool',
        'basic' => 'scuba diving',
        'premium' => 'olympic pool',
        'superior' => 'waterpark with fire and minibar'
    ],
    'games' => [
        'economy' => 'yahtzee',
        'basic' => 'ping pong table',
        'premium' => 'PS5',
        'superior' => 'casino'
    ],
    'media' => [
        'economy' => 'mp3 player',
        'basic' => 'tv',
        'premium' => 'small cinema',
        'superior' => '3D Goggles with 4K sound'
    ],
    'hotel-specific' => [
        'economy' => 'custom-1',
        'basic' => 'custom-2',
        'premium' => 'custom-3',
        'superior' => 'custom-4'
    ],
];
  ```

As tourist wants to collect a set of features (all from one category, or all of one tier), it is profitable for a hotel manager to offer features. But there is a cost, so the hotel manager should think about how much to charge for each feature.

The build cost for the hotel managers of the features are 2, 5, 10 and 17 credits for the four tiers respectively. So if you want to offer the two features pool and PS5 to your guests, the build cost for them is 2 + 10 = 12 credits. 

### Stars &star; &star; &star; &star; &star;

Every hotel has a star rating (1-5), and you decide for yourself the level you are aiming for. If you want to build a five-star top class hotel, you'll have to strive for it. If you are more modest, start with a more simple hotel and see if you want to advance later on. The Rome Hilton wasn't built in a day.

You could build a hotel that you run 100% manually, as long as you fulfill the requirements and the Hotel build instructions and rules.

One star for each fulfilled achivement below.

&star; The hotel website has a graphical presentation of the availibility of the three rooms. Do it yourself or use a calendar package.

&star; The hotel offers a "transferCode service", so that the guest doesn't have to jump back and forth to the central bank.

&star; The hotel dynamically adds **scarcity info** for a room or a feature ("few nights left", "Only one weekend remaining", "3 other guests selected the pool")  

&star; Your hotel offers a discounted package price, either for a certain room and one or more features or for some special dates.

&star; The hotel manager has a secure `admin.php` page where different data can be altered, such as room prices, the star rating, discount levels and whatever you can think of.

## The flow of a booking

1. The user visits your site, finds a room for some dates and gets a total price.
1. The user visits the centralbank and creates a transferCode for the needed amount.
1. The user visits your site and submits amongst other properties their username and transferCode.
1. Your backend checks if the room is available.
1. Your backend checks if the transferCode is valid (otherwise you won't get any money).
1. Your backend posts a receipt to the centralbank. 
1. Your backend stores the booking if OK from the centralbank.
1. Your backend makes a deposit by a request to the centralbank (You get money).
1. Your frontend shows information to the user.

## Hotel build instructions

- The booking calendar MUST be fixed to show only january 2027. Use attributes min and max in the input.
- Every booking has a check-in at 15:00 and checkout at 11:00.

## API endpoints

Base path: `/centralbank`

Unless noted, all endpoints accept `application/json` and return `application/json`. For form submissions (`application/x-www-form-urlencoded`), the parameter names are the same.

## Authentication Model
- `user` + `api_key` (the API key issued via `startCode`) identify a hotel owner.
- `startCode` is only used to obtain an `api_key`.
- Transfer codes represent customer-initiated payments and are consumed on deposit.

## Endpoints

### GET `/centralbank/`
Landing page with forms (HTML).

### POST `/centralbank/startCode`
Exchange a `startCode` (UUID) for an `api_key`. Accepts JSON or form.
Request:
```json
{"startCode": "uuid-string", "user": "FirstName"}
```
Response:
```json
{"api_key": "uuid-string"} | {"error": "message"}
```

### POST `/centralbank/transferCode`
Validate a transferCode and the requested total cost (does not consume it).
Request:
```json
{"transferCode": "uuid-string", "totalCost": 123}
```
Response:
```json
{"status": "success", "transferCode": "...", "totalCost": 123}
```
Errors: 400 with `{"error": "message"}` (invalid/processed/over cost, bad JSON/content type).

### POST `/centralbank/withdraw`
Create a transferCode (customer side) by debiting their account. Accepts JSON or form.
Request (form or JSON):
```json
{"user": "name", "api_key": "uuid-string", "amount": 100}
```
Response:
```json
{"transferCode": "uuid-string", "amount": 100} | {"error": "message"}
```

### POST `/centralbank/deposit`
Consume a transferCode and credit the hotel owner’s account. Accepts JSON or form.
Request (form or JSON):
```json
{"user": "hotelOwner", "transferCode": "uuid-string"}
```
Response:
```json
{"status": "success", "transferCode": "...", "totalCost": 100}
```
Errors: 400 with `{"error": "message"}` (invalid/processed code, same account, user not found).

### POST `/centralbank/receipt`
Record a stay for analytics/points. Requires hotel owner auth.
Request (JSON only):
```json
{
  "user": "hotelOwner",
  "api_key": "ownerApiKey",
  "guest_name": "guest name (required; guest_id also accepted)",
  "arrival_date": "2025-01-05",
  "departure_date": "2025-01-07",
  "features_used": [
    {"activity": "water", "tier": "premium"},
    {"activity": "games", "tier": "premium"}
  ],
  "star_rating": 5
}
```
Notes:
- `features_used` should be sent as activity/tier objects; legacy string names are still accepted if they match active features.
- `guest_name` must not be the same as the authenticated `user`.
- `features_used` is optional; when provided, entries must be allowed and active for the island.
- Duplicate receipts (same island + guest_name + arrival_date) are rejected.
Response:
```json
{"status": "success", "receipt_id": 42} | {"error": "message"}
```

### POST `/centralbank/islands`
Create/update island info and feature selection (hotel owners). Accepts JSON or form.
Request (form or JSON):
```
islandName, hotelName, url, stars, user, api_key, hotel_specific_name (optional), features[activity][tier]=name...
```
Behavior:
- Validates credentials, charges for newly added tiers (economy/basic/premium/superior at 2/5/10/17), blocks if insufficient credit.
- Stores active features per activity/tier; hotel-specific tier names can be customized (non-empty string); removing features does not refund past charges.
Response: JSON or HTML feedback with success/error and charged amount.

### GET `/centralbank/islands`
List islands (JSON).

### POST `/centralbank/islandFeatures`
Fetch active features for the authenticated owner’s island. Accepts JSON or form.
Request:
```json
{"user": "hotelOwner", "api_key": "ownerApiKey"}
```
Response:
```json
{"features": [{"activity":"water","tier":"premium","feature":"olympic pool"}, ...], "island": {"...","hotel_specific_name":"Your label"}}
```

### POST `/centralbank/accountInfo`
Get account credit for a user. Accepts JSON or form.
Request:
```json
{"user": "name", "api_key": "uuid-string"}
```
Response:
```json
{"credit": 100} | {"error": "message"}
```

### POST `/centralbank/vote` (seasonal)
Submit a vote for a hotel site. Accepts JSON or form.
Request:
```json
{"island": 12, "user": "name", "api_key": "uuid-string"}
```
Response:
```json
{"success": "..."} | {"error": "..."}
```
## Error Handling
- JSON errors: HTTP 400 with `{"error": "..."}`
- Auth failures: HTTP 400 or 403 with `{"error": "..."}`
- Duplicates/validation: HTTP 400 with `{"error": "..."}`

## Test
When you want to test your hotel, please use the test-tourist `Rune` with api_key `f50ee7a7-6c0b-4510-b2cf-a213bde097f7`. He has a lot of credits, and if he runs dry, he always finds a way to get some new cash, so all of you can use his good name and resources.

## Showdown - Monday january 11th 08:45

    We meet at school if healthy,
    and present our fine hotel,
    then decide who be poor, who be wealthy,
    only visitor stats will tell.

To clarify, we will meet at school, and for some time try out each others hotel. Each student will switch back and forth between hotel manager to administer your site and tourist to travel around yrgopelago and visit other hotels.
While spending up to 31 days at different hotels and trying to score points by collecting different sets and awards and also try to be as economic as possible, the tourist will use the **same** account as the hotel and the hotel manager uses. So the hotel that you've been building earns money, and you as a tourist spends money when traveling around.

Every response you get from a hotel on booking should be saved in your logbook. You will probably do this manually by copy+paste.

## Awards / Points for the tourists

- 2 point for every hotel that you've visited
- 5 points for every star category you've visited (max 25 points)
- 3 points for every time your visit is two days or more.
- 5/8/13/21 points for using all features to make a complete tier (economy/basic/premium/superior)
- 10 points for using all features in a category (water/games/wheels/cozy)

Prizes for the top three tourist, pointwise :gift:

## Awards for the hotel managers

- Prize for the most money left
- Prize for highest occupancy rate
- Prize for the nicest website (by public vote)

## Grades

This projects is included in the courses `Programmering` and `Datakällor`. In general, the guidelines for G are:

  - Good communication between a database and backend files
  - Code is written DRY (Don't repeat yourself)
  - Database is structured with junction tables if needed and follow relationship models (one-to-one, one-to-many etc)
  - Good use of semantic HTML
  - Naming of files and variables etc are consistent and in line with [naming cheat sheet](https://github.com/kettanaito/naming-cheatsheet)
  - No ai-generated code

The guiding criterias for VG are:

  - All of G criterias fulfilled
  - Code is structured and written so that it is easy to read and understand.
  - Database is created programmatically and PDO is used in a good way.
  - Adhere to [WCAG 1.4.1](https://www.digg.se/webbriktlinjer/alla-webbriktlinjer/anvand-inte-enbart-farg-for-att-formedla-information), [WCAG 3.3.1](https://www.digg.se/webbriktlinjer/alla-webbriktlinjer/visa-var-ett-fel-uppstatt-och-beskriv-det-tydligt) and [WCAG 3.3.2](https://www.digg.se/webbriktlinjer/alla-webbriktlinjer/skapa-tydliga-faltetiketter-ledtexter).
  - Project is structured properly, using `.gitignore` to avoid unnecessary or unwanted files on github, root includes only "dot-files", READMEs, LICENSE and the starting point (index.php). Other files are stored in folders.

Note that this assignment could include an additional oral examination, if the examinator find it necessary.