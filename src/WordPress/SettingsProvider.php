<?php

declare(strict_types=1);

namespace OWC\Api\ZorgNed\WordPress;

/**
 * Registers the WordPress settings page for the ZorgNed connection. Nothing
 * is hardcoded elsewhere: base URL, certificate paths, gemeentecode and the
 * Wmo "regeling" identificatie are all configured through this page.
 *
 * Requires the CMB2 plugin. See docs/wordpress.md for setup instructions.
 */
class SettingsProvider
{
    public const OPTION_KEY = 'owc_zorgned_settings';

    public function register(): void
    {
        add_action('cmb2_admin_init', $this->addSettingsFields(...));
        add_action('admin_notices', $this->queueAdminNotices(...));
    }

    public function addSettingsFields(): void
    {
        $options = new_cmb2_box([
            'id' => 'owc-zorgned-settings',
            'title' => 'ZorgNed instellingen',
            'object_types' => ['options-page'],
            'option_key' => self::OPTION_KEY,
            'parent_slug' => 'options-general.php',
            'capability' => 'manage_options',
        ]);

        $options->add_field([
            'name' => 'Basis URL',
            'desc' => 'Bijvoorbeeld: https://<tenant>.zorgned.nl/webservices/api. '
                . "Zonder een pad zoals '/InkijkAPI/v1'.",
            'attributes' => ['placeholder' => 'https://website.nl'],
            'protocols' => ['https', 'http'],
            'id' => 'zorgned-base-url',
            'type' => 'text_url',
        ]);

        $options->add_field([
            'name' => 'Gemeentecode',
            'desc' => 'De 4-cijferige CBS-gemeentecode waarvoor deze website Wmo-gegevens opvraagt.',
            'id' => 'zorgned-gemeentecode',
            'type' => 'text',
        ]);

        $options->add_field([
            'name' => 'Wmo regeling identificatie',
            'desc' => "De identificatie (niet de omschrijving) van de regeling die in ZorgNed 'Wmo' "
                . 'vertegenwoordigt voor deze gemeente. Dit is geen vaste waarde: zoek deze per gemeente op '
                . 'via het codelijsten-endpoint (regeling). Laat leeg om Wmo-filtering (nog) niet toe te passen.',
            'id' => 'zorgned-wmo-regeling-identificatie',
            'type' => 'text',
        ]);

        $options->add_field([
            'name' => 'Publiek certificaat (.cer/.crt)',
            'desc' => 'Voer het pad in naar het client SSL-certificaat voor mTLS-authenticatie bij ZorgNed.',
            'id' => 'zorgned-ssl-public-cert-file',
            'type' => 'text',
            'sanitization_cb' => $this->sanitizeCertificatePath(...),
        ]);

        $options->add_field([
            'name' => 'Privésleutel (.key)',
            'desc' => 'Voer het pad in naar de bijbehorende privésleutel.',
            'id' => 'zorgned-ssl-private-cert-file',
            'type' => 'text',
            'sanitization_cb' => $this->sanitizeKeyPath(...),
        ]);

        $options->add_field([
            'name' => 'CA-certificaat (.cer/.crt)',
            'desc' => 'Optioneel: het CA-certificaat om de ZorgNed-server te verifiëren.',
            'id' => 'zorgned-ssl-ca-cert-file',
            'type' => 'text',
            'sanitization_cb' => $this->sanitizeCertificatePath(...),
        ]);

        $options->add_field([
            'name' => 'Foutlogging inschakelen',
            'desc' => 'Logt fouten van de ZorgNed-koppeling naar een lokaal logbestand.',
            'id' => 'zorgned-enable-logging',
            'type' => 'checkbox',
            'default' => 0,
        ]);
    }

    /**
     * Prevents directory traversal and verifies the path points to a readable certificate file.
     */
    public function sanitizeCertificatePath(mixed $value, array $fieldArgs, \CMB2_Field $field): string
    {
        if (empty($value)) {
            return '';
        }

        if (! $this->isReadablePath($value)) {
            $this->addFieldError($field, 'Het ingevoerde pad is ongeldig of niet leesbaar.');

            return '';
        }

        return realpath($value);
    }

    /**
     * Prevents directory traversal and verifies the path points to a readable key file.
     */
    public function sanitizeKeyPath(mixed $value, array $fieldArgs, \CMB2_Field $field): string
    {
        return $this->sanitizeCertificatePath($value, $fieldArgs, $field);
    }

    private function isReadablePath(string $path): bool
    {
        $real = realpath($path);

        if (empty($real) || $real !== $path) {
            return false;
        }

        return is_readable($real);
    }

    private function addFieldError(\CMB2_Field $field, string $message): void
    {
        $transientKey = 'cmb2_errors_' . get_current_user_id();
        $current = json_decode((string) get_transient($transientKey), true);

        if (empty($current)) {
            $current = [];
        }

        $current[] = [
            'title' => sprintf('Foutmelding voor veld "%s"', esc_html($field->args['name'])),
            'message' => esc_html($message),
        ];

        set_transient($transientKey, wp_json_encode($current), 45);
    }

    private function queueAdminNotices(): void
    {
        $userId = get_current_user_id();
        $transientKey = 'cmb2_errors_' . $userId;
        $current = json_decode((string) get_transient($transientKey), true);

        if (empty($current)) {
            return;
        }

        foreach ($current as $error) {
            printf(
                '<div class="notice notice-error is-dismissible">
                    <p style="font-weight: bold;">%s</p>
                    <p>%s</p>
                </div>',
                esc_html($error['title'] ?? ''),
                esc_html($error['message'] ?? ''),
            );
        }

        delete_transient($transientKey);
    }
}
