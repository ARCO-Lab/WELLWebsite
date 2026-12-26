# Borealis dataset descriptions

Short description paragraphs for the Borealis **Metadata** tab, one per dataset. Each is written to stand on its
own on the dataset's landing page. Paste the matching paragraph into the dataset's Description field.

All three datasets are licensed Creative Commons Attribution (CC-BY).

---

## WELL West Campus Monthly Data

Continuous environmental monitoring data from the WELL (Watershed-Ecosystems: Living Laboratories) project at
McMaster University's West Campus, in the Ancaster Creek sub-watershed in Hamilton, Ontario, Canada. WELL is a
living-laboratory initiative that instruments a working urban watershed to study how land, water, and ecosystems
respond to weather and human activity over time, and to make the resulting long-term record openly available.

A cluster of instruments at the West Campus site records readings roughly every 10 minutes: a weather station (air
and soil conditions), a multi-parameter water quality sonde (temperature, dissolved oxygen, conductivity, salinity,
total dissolved solids, turbidity, and total suspended solids), and five water level loggers spaced along the creek
(water surface elevation and water temperature). Readings are published as one CSV file per calendar month, with
timestamps in local Hamilton time (America/Toronto), and each file carries the coordinates of every instrument
alongside its readings. New monthly files are added as the record grows, so the dataset is both a continuously
updated time series and the off-site archive of record for the WELL monitoring program. See the dataset README for
the full column layout, the meaning of blank cells, and how to read the per-instrument coordinates.

---

## WELL Ancaster Watershed Sampling Uploads

Grab sampling results from creeks in the Ancaster Creek watershed near McMaster University in Hamilton, Ontario,
Canada, collected as part of the WELL (Watershed-Ecosystems: Living Laboratories) project. These are laboratory
and field results from water samples taken by hand on sampling visits to fixed monitoring sites across the
watershed, and they complement the continuous sensor record in the companion West Campus Monthly Data dataset with
measurements that require lab analysis or periodic field sampling.

The results cover bacteria (E. coli and total coliform), nutrients (nitrogen and phosphorus forms), chloride, and
physical measures such as turbidity, conductivity, and pH, reported against nine named sampling sites on Ancaster,
Tiffany, Sulphur, Coldwater, and Spencer's creeks. Files use a standard long-format CSV (one reading per row) so
that each value is stored with its own unit and quality information, and the uploaded file is the archived copy of
record. New files are added as further sampling visits are processed. The dataset README describes the sites, the
parameters and their units, and the conventions for blank and below-detection values.

---

## WELL Documentation and Templates

Supporting documents for the WELL Ancaster Watershed sampling data from McMaster University in Hamilton, Ontario,
Canada: a blank CSV template and a plain-language format guide. Together they let anyone prepare a sampling results
file in the standard long format that the WELL project accepts, with the correct columns, sites, parameters, and
units, and the conventions for recording blanks and below-detection results. Use these files before uploading
results to the WELL Ancaster Watershed Sampling Uploads dataset.

---

## Still to complete in Borealis before publishing

Done in the repo: the READMEs and these descriptions are cleaned up and accurate. The remaining items are entered
in Borealis under each dataset's **Metadata** tab ("Add + Edit Metadata"), then the WELL curator team reviews and
publishes:

- **Description:** paste the matching paragraph above into each dataset's Description field.
- **Authors + ORCID iDs:** list everyone who collected, processed, or analyzed the data, with their ORCID iDs
  (gathered via the project channel). These become the dataset's author list and suggested citation.
- **Geospatial metadata:** latitude/longitude for the West Campus instrument site, and each of the nine Ancaster
  Creek sampling sites (a point per site, or a bounding box covering the watershed).
- **Documentation placement:** fold the sampling CSV template and format guide into the Sampling Uploads dataset
  (and any shared docs into the relevant dataset) so documentation sits with its data; the standalone
  "Documentation and Templates" dataset is retired once its files are moved.
