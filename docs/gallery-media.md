# Clinic gallery and video

Under Galleries → All Galleries, edit the Gallery page entries for Smile gallery, Clinical close-ups, Dental models and Before & After. Add images from Media Library, drag to reorder, remove individual entries, then Update. The comparison belongs to the gallery page entry. Home Before & After remains separate. Update alternative text in Media Library. An empty group is hidden.

Under Galleries → Gallery video, select the video and poster and save. Both placements share the selection across all languages. Use a browser-compatible MP4 and a matching portrait poster. Removing the video hides both players without deleting files.

Deploy code from main. Media files are in WordPress uploads. Attachment IDs, gallery ordering and video selections are database content. Back up both before moving hosts.

## One-time migration from dac-gallery 1.1.1

Deploy the theme while the legacy plugin remains active. Open Gallery video as an administrator and run Import clinic media. Check the three group counts (6, 3, 6), the extra comparison and the video settings. After the completion notice deactivate the plugin, purge caches and verify all language variants. The plugin may be reactivated for rollback while its source files remain installed. It will display its original media instead of subsequent editor changes. Do not run the importer on a fresh install without the legacy plugin.
