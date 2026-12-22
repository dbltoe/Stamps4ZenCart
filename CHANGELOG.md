# Changelog

## 1.0.3 (2026-12-22)

- The one step that turns a label's base64 text from Stamps.com back into its PNG or PDF now lives in a small file of its own, `admin/includes/classes/s4z_label_bytes.php`. It sat in the large file that also holds the Stamps.com client, and the Plugins Library's scan flagged that file. The label bytes are only ever shown or printed, never run.
- No changes in how it works. To upgrade, copy the v1.0.3 folder into zc_plugins/Stamps4ZenCart/ beside the old one, then click Upgrade in Plugin Manager; every setting and the Stamps.com connection are kept.

## 1.0.2 (2026-12-20)

- Tested on Zen Cart 2.0.2, 2.1.1 and 2.2.3, which are now in the manifest's list of supported versions.
- The manifest now carries the plugin's Plugins Library ID, so Plugin Manager can show when a newer version is available.
- The author shown in Plugin Manager and in the README is now myZenCartZone.com (dbltoe).
- README: new Donations section.
- No changes in how it works. To upgrade, copy the v1.0.2 folder into zc_plugins/Stamps4ZenCart/ beside the old one, then click Upgrade in Plugin Manager; every setting and the Stamps.com connection are kept.

## 1.0.1 (2026-11-15)

- License: GNU General Public License version 2. v1.0.0 was first released under version 3, which the Zen Cart Plugins Library doesn't accept.
- No changes in how it works; upgrading over v1.0.0 keeps every setting.

## 1.0.0 (2026-11-10)

First release:

- Connect a store to Stamps.com through the myZenCartZone connection service.
- Check addresses and get USPS rates.
- Buy, reprint and void labels.
- Track shipments.
- Schedule USPS pickups and create SCAN forms.
- See the Stamps.com balance before buying.
- Print a sample label to check alignment.
- U.S. destinations only.
- Notifiers for add-ons: allow an order, add form fields, change the Stamps.com
  request, and react to a bought or voided label (docs/CUSTOMIZING.md).
