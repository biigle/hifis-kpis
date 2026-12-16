# BIIGLE HIFIS KPIs

[![Test status](https://github.com/biigle/hifis-kpis/workflows/Tests/badge.svg)](https://github.com/biigle/hifis-kpis/actions?query=workflow%3ATests)

BIIGLE module for KPI tracking as a HIFIS service.

KPI values are recorded daily at 00:05 by a scheduled job and are stored with the timestamp of the run. Each value is identified by its type. The values can be fetched as JSON from an API endpoint, e.g. by a CI/CD job that appends them to the CSV file in the HIFIS KPI repository.

## Installation

1. Run `composer require biigle/hifis-kpis`.
2. Run `php artisan migrate`.
3. Set `HIFIS_KPIS_TOKEN` in the `.env` file to a random secret token.

## Usage

```
GET /api/v1/hifis-kpis?since=<ISO 8601 date or date-time>
Authorization: Bearer <HIFIS_KPIS_TOKEN>
```

Returns all values recorded *after* `since` (remember to URL-encode `+` in time zone offsets). Timestamps are returned in UTC. Example:

```json
[
    {
        "date": "2026-12-16T00:05:03+00:00",
        "values": {
            "user_count": 1234
        }
    }
]
```

### Recorded KPIs

| Type | Description |
|---|---|
| `user_count` | Total number of user accounts. |
| `active_users_30d` | Number of users who were active during the 30 days before the recording. |
| `active_users_365d_<affiliation>` | Number of users with the affiliation who were active during the 365 days before the recording. Affiliations: `awi`, `cispa`, `desy`, `dkfz`, `dlr`, `dzne`, `fzj`, `geomar`, `gfz`, `gsi`, `hzb`, `hzdr`, `hereon`, `hzi`, `hmgu`, `kit`, `mdc`, `ufz`. The affiliation is matched case-insensitively. |
| `active_users_365d_external` | Number of users with any other or no affiliation who were active during the 365 days before the recording. |
| `unique_affiliations` | Number of different affiliations of all users. Affiliations are compared case-insensitively. Users without affiliation count as one additional affiliation. |
| `file_size_tb` | Total size of all images and videos in TB (10^12 bytes), rounded to three decimals. |
| `file_count` | Total number of images and videos. |
| `datapoint_count` | Total number of image and video annotation labels. |

### Adding a recorder

Create a class that extends `Biigle\Modules\HifisKpis\Recorders\Recorder` and add it to the `recorders` array of the config (publish it with `php artisan vendor:publish --tag=config`). The `record()` method returns the recorded values keyed by their type. The types must be unique across all recorders.

## Developing

Take a look at the [development guide](https://github.com/biigle/core/blob/master/DEVELOPING.md) of the core repository to get started with the development setup.

## Contributions and bug reports

Contributions to BIIGLE are always welcome. Check out the [contribution guide](https://github.com/biigle/core/blob/master/CONTRIBUTING.md) to get started.
